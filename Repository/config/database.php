<?php

class database
{
    public static function connect()
    {
        return new PDO('mysql:host=127.0.0.1;dbname=atl_db', 'root', 'root_password', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
