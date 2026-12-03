<?php
return [
    'default'=>'sqlite',
    'connections'=>['sqlite'=>['driver'=>'sqlite','database'=>env('DB_DATABASE',base_path('../rapor.sqlite3')),
        'prefix'=>'','foreign_key_constraints'=>true,'busy_timeout'=>15000,'journal_mode'=>'WAL','transaction_mode'=>'IMMEDIATE']],
];
