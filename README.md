# WordPress Elementor Toolkit

A standalone portfolio example demonstrating custom WordPress plugin development and Elementor's widget API. Newly developed sample, not extracted from a client project.

## Features

- Custom call-to-action widget with editable heading, description and link.
- Dynamic tag support for content and URL.
- Elementor style control for heading color.
- Escaped HTML output and safe external link attributes.
- Loads the widget only when Elementor registers widgets.

## Installation

Copy this repository into `wp-content/plugins/wordpress-elementor-toolkit`, activate Elementor and then Developer Elementor Toolkit. Open the Elementor editor and search for **Toolkit CTA**.

## Verification checklist

- Activate with Elementor disabled: no fatal error.
- Activate with Elementor enabled and add Toolkit CTA to a page.
- Edit content, link and heading color; preview and publish.
- Check external links and escaping of HTML entered in text fields.

PHP 7.4+ required. This initial sample has not yet been integration-tested against a live WordPress/Elementor installation. No production-readiness claim is made.
