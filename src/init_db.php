<?php
$db = new SQLite3(__DIR__ . '/challenge.sqlite');

$db->exec("CREATE TABLE IF NOT EXISTS submissions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    passphrase TEXT NOT NULL,
    submitted_at TEXT DEFAULT CURRENT_TIMESTAMP
)");

$db->exec("CREATE TABLE IF NOT EXISTS config (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL
)");

// Passphrase decoded from base64 in security.txt
$db->exec("INSERT OR IGNORE INTO config (key, value) VALUES
    ('passphrase', 'open_sesame_arcanebytes'),
    ('flag', 'softwarica_ctf{c0ngr@ts_y0u_@r3_n0w_@n_b391n33r_@t_ctfs}')
");

chmod(__DIR__ . '/challenge.sqlite', 0666);
echo "DB initialized.\n";
