<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        DB::unprepared(<<<'SQL'
CREATE TABLE IF NOT EXISTS project(id INTEGER PRIMARY KEY,name TEXT UNIQUE,paths TEXT,stage TEXT,gaps TEXT, manual INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS note(id INTEGER PRIMARY KEY,p INTEGER,day TEXT,kind TEXT,body TEXT);
CREATE TABLE IF NOT EXISTS automatic_status(p INTEGER PRIMARY KEY, fingerprint TEXT,stage TEXT,gaps TEXT,updated TEXT);
CREATE TABLE IF NOT EXISTS "report"(id INTEGER PRIMARY KEY,kind TEXT,start TEXT,end TEXT,
                       body TEXT,projects TEXT,state TEXT DEFAULT 'Taslak',recipient TEXT DEFAULT '',
                       sent TEXT DEFAULT '',edited INTEGER DEFAULT 0,fingerprint TEXT DEFAULT '',
                       suggestion TEXT DEFAULT '',scope INTEGER NOT NULL DEFAULT 0, included_notes TEXT DEFAULT '[]',UNIQUE(kind,start,end,scope));
CREATE TABLE IF NOT EXISTS reviewed_summary(source_hash TEXT PRIMARY KEY, summary TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS dismissed_draft(kind TEXT,start TEXT,end TEXT,scope INTEGER,
        PRIMARY KEY(kind,start,end,scope));
SQL);
    }
    public function down(): void {}
};
