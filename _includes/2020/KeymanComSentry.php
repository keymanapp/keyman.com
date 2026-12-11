<?php
  declare(strict_types=1);

  namespace Keyman\Site\com\keyman;

  require_once _KEYMANCOM_COMMON . '/KeymanSentry.php';
  require_once _KEYMANCOM_COMMON . '/SiteEnvironment.php';

  use Keyman\Site\Common\KeymanSentry;
  use Keyman\Site\Common\SiteEnvironment;

  class KeymanComSentry {
    static function init() {
      KeymanSentry::Init(SiteEnvironment::$SENTRY_DSN_KEYMAN_COM);
    }
    static function GetBrowserHTML() {
      return KeymanSentry::GetBrowserHTML(SiteEnvironment::$SENTRY_DSN_KEYMAN_COM);
    }
  }