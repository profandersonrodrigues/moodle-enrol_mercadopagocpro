# Mercado Pago PHP SDK (bundled)

This directory contains an unmodified copy of the official Mercado Pago SDK for
PHP (`mercadopago/dx-php`), version 3.14.0, released under the MIT licence.

* Upstream: <https://github.com/mercadopago/sdk-php>
* Licence: MIT (see LICENSE)

It is bundled so the plugin can be installed on sites that do not run Composer.
`enrol_mercadopagocpro\local\sdk` registers a PSR-4 autoloader for the
`MercadoPago\` namespace pointing at `src/MercadoPago`.

Use the copy shipped with the plugin. Install development tools only at the Moodle
root. The plugin loads the bundled sources directly. Its diagnostic command
reports unexpected Composer artefacts inside the plugin.

When updating the SDK, check the source files against the official tag, retain
the licence and update the version in thirdpartylibs.xml. This README is specific
to the Moodle distribution.
