---
title: Upgrading phpgeo
---

### Upgrade from phpgeo 5.x to phpgeo 6.x

### Requirements

- *phpgeo* 6.x requires at least PHP 8.2.

### Update phpgeo

- run `composer require mjaschen/phpgeo:^6.0` or
- update the version constraint in your `composer.json` to `^6.0` and run `composer update`

### Update Your Code

*phpgeo* has some breaking changes in the 6.x release line. Please refer to the following list to see what has changed
and what you need to do to upgrade your code.

- Ensure your class has a `getBounds()` method if you implement `GeometryInterface` in your own classes.

## Upgrade from phpgeo 4.x to phpgeo 5.x

### Requirements {#requirements_1}

- *phpgeo* 5.x requires at least PHP 8.1.

### Update phpgeo {#update-phpgeo_1}

- run `composer require mjaschen/phpgeo:^5.0` or
- update the version constraint in your `composer.json` to `^5.0` and run `composer update`

### Update Your Code {#update-your-code_1}

`setPoint1()` and `setPoint2()` methods were removed from `Line` – the `Line` class now is immutable. Use the constructor to create a new instance of `Line`.

There are some new deprecations introduced in 5.0, please see the [change log](https://github.com/mjaschen/phpgeo/blob/main/CHANGELOG.md) for a detailed list and update your code accordingly to be prepared for 6.0.

## Upgrade from phpgeo 3.x to phpgeo 4.x

### Requirements {#requirements_2}

- *phpgeo* 4.x requires at least PHP 7.3 and fully supports PHP 8

### Update phpgeo {#update-phpgeo_2}

- run `composer require mjaschen/phpgeo:^4.0` or
- update the version constraint in your `composer.json` to `^4.0` and run `composer update`

### Update Your Code {#update-your-code_2}

- Setters in `DMS` and `Line` classes are deprecated and will be removed
  with the next release. Use constructor arguments instead.

No breaking changes were introduced with *phpgeo* 3.0.

## Upgrade from phpgeo 2.x to phpgeo 3.x

### Requirements {#requirements_3}

- *phpgeo* 3.x requires at least PHP 7.2

### Update phpgeo {#update-phpgeo_3}

- run `composer require mjaschen/phpgeo:^3.0` or
- update the version constraint in your `composer.json` to `^3.0` and run `composer update`

### Update Your Code {#update-your-code_3}

The result of `Ellipsoid::getName()` for the built-in *WGS-84* ellipsoid returned `World␣Geodetic␣System␣␣1984` in *phpgeo* 2.x (two space characters before `1984`). Starting with *phpgeo* 3.0, the result is `World␣Geodetic␣System␣1984` (single space character before `1984`). Please verify that your code is still working if you're using that result.

Starting with *phpgeo* 3.0 class constant visiblity modifiers are used. One class constant was changed to *private* visibility: `BearingSpherical::EARTH_RADIUS`. Please verify that your code isn't using that class constant.

No further breaking changes were introduced with *phpgeo* 3.0.
