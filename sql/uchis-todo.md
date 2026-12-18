You are asked to implement the following features.
If you need more context, stop and ask.
Don't overcomplicate things, it should be simple but smart, and reliable, and readable too.
- "add a new task" button on the tasks page
- this button displays a pop up with just one input field "task name", and a button "add" after clicking "add", it just goes back to the tasks' list
- "add new substask" button on the subtask page 
This button displays a pop up with just one input field "subtask name", and a button "add" after clicking "add", it takes the user to the corresponding task, with a checkbox on each task
- add column completion_date for task_details so we can trace if it's done or not 
- add checkbox for each subtask, on checking this checkbox, the completion_date automatically changes to now, and on unchecking it, we delete the completion_date, when all subtasks of a task are all checked, the task is done too
- add delete and edit button on each task
- clicking delete will not delete it immediately, add confirmation
- edit button takes on a new page where the task name can be editable (not readonly then), as well as the subtasks' name
- there are cancel and save buttons on the edit page. Clicking save will save all changes to the database, clicking cancel takes to the tasks list
- each input field should be validated server side. (to prevent users from inspecting and changing input type text to number for example)
- each task's subtask should not be fetched once, it should be fetched 10 by 10, so one task's subtask list is paginated by 10, and each page, just fetch 10

Some changes to be made from the features you implemented:
- delete confirmation should be a pop-up instead of a new page
- remove the ordered list numbers from the subtasks
- the delete button should be red to for indicating danger
- create a new sql file for creating a task with 35 subtask to test the pagination
- on the edit page, the task's field should be bigger to indicate that it's the title and bolded too, cancel should be red, and save should be green