<?php
final class ConversionRoutes{
 public static function dashboard(array $q=[]):string{return self::u('/conversiones','conversiones-dashboard.php',$q);}
 private static function u(string $c,string $l,array $q=[]):string{$p=$c;return $q?$p.'?'.http_build_query($q):$p;}}
