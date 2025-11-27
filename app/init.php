<?php
// app/init.php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/gemini.php';

// Core files
require_once __DIR__ . '/core/App.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Env.php';
require_once __DIR__ . '/core/Fonnte.php';

// Models (opsional, hanya kalau kamu butuh akses langsung)
require_once __DIR__ . '/model/HasilLabModel.php';
require_once __DIR__ . '/model/LaporanModel.php';
require_once __DIR__ . '/model/PasienModel.php';
require_once __DIR__ . '/model/PermintaanModel.php';
