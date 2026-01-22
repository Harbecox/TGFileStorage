-- Создание базы данных
CREATE DATABASE tg_file_storage
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Создание пользователя с сложным паролем
CREATE USER 'tg_file_storage'@'localhost'
IDENTIFIED BY 'TgF$8r!2Lp#X9vQm';

-- Выдача всех прав на базу
GRANT ALL PRIVILEGES ON tg_file_storage.* TO 'tg_file_storage'@'localhost';

-- Применение изменений
FLUSH PRIVILEGES;


curl.exe -F "file=@minio.license" http://127.0.0.1:8000/api/files
