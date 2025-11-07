# Laravel Task Manager

Система управления задачами

## Технологический стек

- **Backend**: Laravel 10
- **Database**: MySQL 8.0
- **Cache/Queue**: Redis
- **Web Server**: Nginx
- **Mail Testing**: MailHog
- **Containerization**: Docker & Docker Compose
- **Authentication**: Laravel Sanctum (Token-based)
- **File Management**: Spatie Media Library

## Тесирование через cURL

```bash
# 1. Login and save token
TOKEN=$(curl -s -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"john@example.com","password":"password"}' \
  | jq -r '.token')

```

```bash
echo "Token: $TOKEN"
```

```bash
# 2. Create a new task
curl -X POST http://localhost:8080/api/projects/1/tasks \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -F "title=Test Task from API" \
  -F "description=Testing the API" \
  -F "status=planned" \
  -F "completion_date=2025-11-30" \
  -F "assignee_id=2"
```

```bash
# 3. Get all tasks for project 1
curl -X GET http://localhost:8080/api/projects/1/tasks \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" | jq
```

```bash
# 4. Get tasks with filter
curl -X GET "http://localhost:8080/api/projects/1/tasks?status=planned" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" | jq
```

```bash
# 5. Get specific task
curl -X GET http://localhost:8080/api/tasks/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" | jq
```

```bash
# 6. Update task status
curl -X PUT http://localhost:8080/api/tasks/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -F "status=in_progress"
```

```bash
# 7. Delete task
curl -X DELETE http://localhost:8080/api/tasks/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"
```

```bash
# 8. Logout
curl -X POST http://localhost:8080/api/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"
```