<?php
$metoda = 'aes-256-cbc';
$kljuc = hash('sha256', 'moja_tajna_lozinka_123', true); // 32 bajta = 256 bita
$mapaUpload = 'uploads';
$mapaDekript = 'dekriptirano';
if (!is_dir($mapaUpload)) { mkdir($mapaUpload); }
if (!is_dir($mapaDekript)) { mkdir($mapaDekript); }