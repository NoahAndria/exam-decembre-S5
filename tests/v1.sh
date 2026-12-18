#!/bin/bash
BASE=http://localhost:8000/api/v1

curl -s $BASE/reservations > /tmp/v1_liste.json

curl -s "$BASE/reservations/1" > /tmp/v1_detail.json

curl -s -X POST $BASE/reservations \
  -H "Content-Type: application/json" \
  -d '{
    "id_reserveur": 1,
    "id_depart": 1,
    "nombre_places": 2,
    "dateReservation": "2026-12-18 10:00:00"
  }' > /tmp/v1_insert.json

  curl -s -X PUT $BASE/reservations/1 \
  -H "Content-Type: application/json" \
  -d '{"nombre_places": 3}' > /tmp/v1_update.json

  curl -s -X DELETE $BASE/reservations/1 > /tmp/v1_delete.json