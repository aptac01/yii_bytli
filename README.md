# yii_bytli
Тестовое задание для геномед на yii+MySQL+jQuery+Bootstrap

Формулировка задания - в task.md

## Установка

### Требования
* Docker
* Docker Compose

Я использовал версию докера с их сайта https://docs.docker.com/engine/

### Запуск

1. Клонировать репозиторий
```bash
git clone <ссылка на репозиторий>
cd проект
```

2. Раскомментировать 4 строку в файле .deploy_scripts/entrypoint.sh
Чтобы было вот так:
```bash
source .deploy_scripts/only_first_time.sh
```
Это нужно только перед первым запуском, после него строку надо закомментировать обратно.
Для установки некоторых зависимостей может понадобиться vpn (packagist.org у меня тормозит или таймаутится)

3. Настроить права на папку с проектом, для этого из папки проекта выполнить команду:
```bash
sudo ./.deploy_scripts/permissions.sh
```

4. Запустить докер образ
```bash
docker compose up
```

Приложение будет доступно по адресу http://localhost:8088.

5. (Опционально) можно заполнить cookieValidationKey в config/params.php рандомным текстом