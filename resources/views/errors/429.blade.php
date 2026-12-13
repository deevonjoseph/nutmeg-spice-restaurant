@extends('layouts.error', [
    'title' => 'Too many requests',
    'eyebrow' => 'Too many requests',
    'code' => '429',
    'heading' => 'Slow down a moment',
    'message' => "You have made a lot of requests in a short time. Give it a minute, then try again.",
])
