# A php wrapper to use Docto converter

[![Latest Version on Packagist](https://img.shields.io/packagist/v/tobya/doctowrapper.svg?style=flat-square)](https://packagist.org/packages/tobya/doctowrapper)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/tobya/doctowrapper/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/tobya/doctowrapper/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/tobya/doctowrapper/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/tobya/doctowrapper/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/tobya/doctowrapper.svg?style=flat-square)](https://packagist.org/packages/tobya/doctowrapper)

This is a very simple wrapper around the [DocTo](https://github.com/tobya/Docto) command line tool.


## Support us

Visit [Docto.Works](https://docto.works)

## Installation

You can install the package via composer:

```bash
composer require tobya/doctowrapper
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="doctowrapper-config"
```

This is the contents of the published config file:

```php
return [

    'path' => env('DOCTO_PATH', ''),
];
```


## Usage

```php
 \Tobya\Docto\Facades\Docto::Input('C:\Temp\Dump\\')
        ->output('C:\OutputsABC')
        ->format('wdformatPDF')        
        ->convert();
```

## Testing

```bash
composer test
```



## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Toby Allen](https://github.com/tobya)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
