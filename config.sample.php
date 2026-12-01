<?php
const DB_HOST='localhost', DB_NAME='kathaframe', DB_USER='root', DB_PASS='';
const OWM_KEY='PUT_YOUR_OPENWEATHER_KEY_HERE';
function db(){return new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}
