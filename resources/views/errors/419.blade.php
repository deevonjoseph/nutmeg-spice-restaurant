@extends('layouts.error', [
    'title' => 'Form timed out',
    'eyebrow' => 'Session expired',
    'code' => '419',
    'heading' => 'That form timed out',
    'message' => "For your safety, a page that sits untouched for a while is put aside. Go back, reload the form, and send it again.",
])
