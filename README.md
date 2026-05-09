## Улучшенный пример авторизации с использованием slim4-Middleware и механизма сессий

### Создать проект Slim:

```
docker compose up -d --build
docker exec -it --user www-data nginx-phpfpm bash
composer require slim/slim:"4.*" slim/psr7 odan/session slim/twig-view
```
