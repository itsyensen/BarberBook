<?php

require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/contact-repository.php';
require_once __DIR__ . '/../../validations/contact-validation.php';

requirePost('index.php#contact');
requireCsrf('index.php#contact');

$input = [
  'name' => requestString('name'),
  'email' => strtolower(requestString('email')),
  'phone' => requestString('phone'),
  'subject' => requestString('subject'),
  'message' => requestString('message'),
];

$errors = validateContactInput($input);

if ($errors !== []) {
  setFormState($errors, $input);
  flash('error', 'Pesan belum terkirim', 'Periksa kembali data yang kamu isi.');
  redirect('index.php#contact');
}

createContactMessage($input);

flash('success', 'Pesan terkirim', 'Terima kasih! Admin akan membalas pesanmu secepatnya.');
redirect('index.php#contact');
