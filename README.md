# OpiCalc Drug Reference for OpenEMR

A source preview of an OpenEMR custom module for server-side drug search and pairwise interaction lookup. It adds an administrator-only reference page under Modules. It does not read patient charts or write to the OpenEMR database.

## Status

PHP syntax and isolated unit tests pass using test doubles. An isolated Composer installation using the OpenEMR installer plugin 0.1.5 placed the module in the expected directory and autoloaded both SDK and module classes. Installation and behavior in a running OpenEMR instance still need verification. Use a disposable test instance before considering deployment. This module has not been approved or listed by OpenEMR.

## Test installation

Use an OpenEMR test installation with PHP 8.1 or later and HTTPS stream support. From the OpenEMR root, add the public repositories and install the module using Composer.

~~~sh
composer config repositories.opicalc-sdk vcs https://github.com/jjingofarouk/opicalc-php
composer config repositories.opicalc-module vcs https://github.com/jjingofarouk/opicalc-openemr-module
composer require opicalc/oe-module-opicalc:^1.0
~~~

Review Composer's module installer plugin permission if prompted. In OpenEMR, open Modules → Manage Modules, register, install and enable the module. An administrator should then see OpiCalc Drug Reference in the Modules menu. Verify the page and both lookup actions in the test instance.

Set OPICALC_API_KEY in the PHP server environment using your deployment's secret management. Do not put the key in the repository, browser, or a shared configuration file. PHP-FPM may need explicit environment configuration. Use a sandbox key for testing and an eligible plan if required.

## Data handling

Each lookup sends the entered drug names to the OpiCalc API. Do not enter patient identifiers or clinical notes. The module does not persist lookup input or responses. OpenEMR, web server and infrastructure logging depend on local configuration. Review https://www.opicalc.com/developers/data-handling before use. A missing interaction match does not establish safety. Independently review results before clinical use.

## Tests

Run php tests/module.php and lint the PHP files. The tests cover request selection, rejected input, output escaping and menu construction using stand-ins for OpenEMR and the API client. They do not validate OpenEMR authentication, installation, rendering or a live API request.

Developer documentation https://www.opicalc.com/developers/docs

Support hello@opicalc.com
