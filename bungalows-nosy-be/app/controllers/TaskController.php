<?php

namespace app\controllers;

use app\models\Task;
use app\models\TaskDetail;
use Flight;

class TaskController
{
    public static function index(string $error = '', string $title = ''): void
    {
        if (!self::authorize()) {
            return;
        }
        Flight::render('tasks/index', ['tasks' => Task::findAll(), 'error' => $error, 'title' => $title]);
    }

    public static function create(): void
    {
        if (!self::authorize(true)) {
            return;
        }
        $title = Flight::request()->data->title;
        if (!self::validName($title)) {
            Flight::response()->status(422);
            self::index('Enter a task name of 1–200 characters, without control characters.', is_string($title) ? $title : '');
            return;
        }
        Task::creer(['title' => trim($title)]);
        Flight::redirect('/tasks');
    }

    public static function show(string $id): void
    {
        $data = self::taskPage($id);
        if ($data !== null) {
            Flight::render('tasks/details', $data + ['error' => '', 'description' => '']);
        }
    }

    public static function addDetail(string $id): void
    {
        if (!self::authorize(true)) {
            return;
        }
        $data = self::taskPage($id);
        if ($data === null) {
            return;
        }
        $description = Flight::request()->data->description;
        if (!self::validName($description)) {
            Flight::response()->status(422);
            Flight::render('tasks/details', $data + [
                'error' => 'Enter a subtask name of 1–200 characters, without control characters.',
                'description' => is_string($description) ? $description : '',
            ]);
            return;
        }
        if (!TaskDetail::addDetail($id, trim($description))) {
            Flight::halt(404, 'Task not found.');
            return;
        }
        $task = Task::findById($id);
        Flight::redirect($task ? '/tasks/' . $id . '?page=' . (int) ceil($task['detail_count'] / 10) : '/tasks');
    }

    public static function complete(string $id, string $detailId): void
    {
        if (!self::authorize(true)) {
            return;
        }
        $data = self::taskPage($id);
        if ($data === null) {
            return;
        }
        $completed = Flight::request()->data->completed;
        if (!in_array($completed, ['0', '1'], true)) {
            Flight::halt(422, 'Invalid completion value.');
            return;
        }
        if (!TaskDetail::setCompletion($id, $detailId, $completed === '1')) {
            Flight::halt(404, 'Subtask not found.');
            return;
        }
        Flight::redirect('/tasks/' . $id . '?page=' . $data['page']);
    }

    public static function edit(string $id): void
    {
        $writing = Flight::request()->method === 'POST';
        if (!self::authorize($writing)) {
            return;
        }
        $data = self::taskPage($id);
        if ($data === null) {
            return;
        }
        $error = '';
        if ($writing) {
            $title = Flight::request()->data->title;
            $details = Flight::request()->data->details ?? [];
            $expected = array_column($data['details'], 'id');
            if (!self::validName($title) || !is_array($details) || count($details) !== count($expected)
                || array_diff(array_keys($details), $expected)) {
                $error = 'Enter a task name of 1–200 characters and submit only the subtasks on this page.';
            } else {
                foreach ($details as $description) {
                    if (!self::validName($description)) {
                        $error = 'Each subtask name must have 1–200 characters, without control characters.';
                        break;
                    }
                }
            }
            if ($error === '') {
                try {
                    Task::update($id, trim($title), array_map('trim', $details));
                    Flight::redirect('/tasks');
                    return;
                } catch (\DomainException $exception) {
                    $error = $exception->getMessage();
                }
            }
            $data['task']['title'] = is_string($title) ? $title : '';
            foreach ($data['details'] as &$detail) {
                if (is_array($details) && isset($details[$detail['id']]) && is_string($details[$detail['id']])) {
                    $detail['description'] = $details[$detail['id']];
                }
            }
            unset($detail);
            Flight::response()->status(422);
        }
        Flight::render('tasks/edit', $data + ['error' => $error]);
    }

    public static function delete(string $id): void
    {
        if (!self::authorize(true)) {
            return;
        }
        $task = Task::findById($id);
        if (!$task) {
            Flight::halt(404, 'Task not found.');
            return;
        }
        if (Flight::request()->data->confirm !== '1') {
            Flight::halt(422, 'Confirm deletion before continuing.');
            return;
        }
        if (!Task::archiver($id)) {
            Flight::halt(404, 'Task not found.');
            return;
        }
        Flight::redirect('/tasks');
    }

    private static function authorize(bool $writing = false): bool
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['user'])) {
            Flight::redirect('/backoffice/login');
            return false;
        }
        if ($writing && !AuthController::hasValidToken()) {
            Flight::halt(403, 'Invalid form token. Reload the page.');
            return false;
        }
        return true;
    }

    private static function validName($value): bool
    {
        return is_string($value) && preg_match('/\A[^\x00-\x1F\x7F]{1,200}\z/u', trim($value)) === 1;
    }

    private static function taskPage(string $id): ?array
    {
        if (!self::authorize()) {
            return null;
        }
        $page = filter_var(Flight::request()->query->page ?? '1', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => intdiv(PHP_INT_MAX, 10)],
        ]);
        if ($page === false) {
            Flight::halt(400, 'Invalid page number.');
            return null;
        }
        $task = Task::findById($id);
        if (!$task) {
            Flight::halt(404, 'Task not found.');
            return null;
        }
        $pages = max(1, (int) ceil($task['detail_count'] / 10));
        if ($page > $pages) {
            Flight::halt(404, 'Page not found.');
            return null;
        }
        return ['task' => $task, 'details' => TaskDetail::findDetails($id, $page), 'page' => $page, 'pages' => $pages];
    }
}
