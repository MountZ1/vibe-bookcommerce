<?php

if (! function_exists('slugger')) {

  function slugger(string $text): string
  {
    $text = transliterator_transliterate('Any-Latin; Latin-ASCII;', $text) ?: $text;

    $text = strtolower($text);

    $text = preg_replace('/[^a-z0-9]+/', ' ', $text);

    $text = trim($text);
    $text = preg_replace('/\s+/', '-', $text);

    return $text;
  }
}
