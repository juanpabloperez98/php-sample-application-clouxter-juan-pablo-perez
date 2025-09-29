<?php

return new PDO(
    "mysql:host=db;dbname=sample;port=3306;charset=utf8mb4",
    "sampleuser",
    "samplepass",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_PERSISTENT => true
    ]
);
