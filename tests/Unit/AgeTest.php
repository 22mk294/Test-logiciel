<?php

test('cas base: renvoie majeur', function () {
    $result = estMajeur(24);
    expect($result)->toBeTrue();
});

test('cas base : renvoie mineur', function () {
    $result = estMajeur(12);
    expect($result)->toBeFalse();
});

test('cas base :renvoie exception pour age negatif (cas de base)', function () {
    expect(fn() => estMajeur(-5))->toThrow(\InvalidArgumentException::class, "L'age doit etre superieur ou egale a 0");
});

test('cas limite : renvoie majeur pour age egale a 18', function () {
    $result = estMajeur(18);
    expect($result)->toBeTrue();
});

test('cas limite : renvoie mineur pour age egale a 17', function () {
    $result = estMajeur(17);
    expect($result)->toBeFalse();
});

test('cas limite : renvoie mineur pour age egale a 0', function () {
    $result = estMajeur(0);
    expect($result)->toBeFalse();
});

test('cas limite :renvoie exception pour age egale a -1', function () {
    expect(fn() => estMajeur(-1))->toThrow(\InvalidArgumentException::class, "L'age doit etre superieur ou egale a 0");
});

test('cas limite : renvoie majeur pour PHP_INT_MAX - 1', function () {
    $result = estMajeur(PHP_INT_MAX - 1);
    expect($result)->toBeTrue();
});

test('cas limite :renvoie majeur pour PHP_INT_MAX', function () {
    $result = estMajeur(PHP_INT_MAX);
    expect($result)->toBeTrue();
});

test('exception : renvoie exception pour PHP_INT_MIN', function () {
    expect(fn() => estMajeur(PHP_INT_MIN))->toThrow(\InvalidArgumentException::class, "L'age doit etre superieur ou egale a 0");
});

test('exception : renvoie  erreur (overflow)pour PHP_INT_MAX + 1', function () {
    expect(fn() => estMajeur(PHP_INT_MAX + 1))->toThrow(\TypeError::class);
});
