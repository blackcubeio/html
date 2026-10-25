<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Stringable;
use Blackcube\Html\Tag\Base\NormalTag;
use Blackcube\Html\Tag\Base\TagContentTrait;

/**
 * The form tag.
 *
 * @see https://html.spec.whatwg.org/multipage/forms.html#the-form-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Form extends NormalTag
{
    use TagContentTrait;

    public const ENCTYPE_APPLICATION_X_WWW_FORM_URLENCODED = 'application/x-www-form-urlencoded';
    public const ENCTYPE_MULTIPART_FORM_DATA = 'multipart/form-data';
    public const ENCTYPE_TEXT_PLAIN = 'text/plain';

    private ?string $csrfToken = null;
    private ?string $csrfName = null;

    public function get(?string $url = null): static
    {
        $new = clone $this;
        $new->attributes['method'] = 'GET';
        if ($url !== null) {
            $new->attributes['action'] = $url;
        }
        return $new;
    }

    public function post(?string $url = null): static
    {
        $new = clone $this;
        $new->attributes['method'] = 'POST';
        if ($url !== null) {
            $new->attributes['action'] = $url;
        }
        return $new;
    }

    public function csrf(string|Stringable|null $token, string $name = '_csrf'): static
    {
        $new = clone $this;
        $new->csrfToken = $token === null ? null : (string) $token;
        $new->csrfName = $name;
        return $new;
    }

    /**
     * Character encodings to use for form submission.
     *
     * @see https://html.spec.whatwg.org/multipage/forms.html#attr-form-accept-charset
     */
    public function acceptCharset(?string $charset): static
    {
        $new = clone $this;
        $new->attributes['accept-charset'] = $charset;
        return $new;
    }

    /**
     * The URL to use for form submission.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fs-action
     */
    public function action(?string $url): static
    {
        $new = clone $this;
        $new->attributes['action'] = $url;
        return $new;
    }

    /**
     * Default setting for autofill feature for controls in the form.
     *
     * @see https://html.spec.whatwg.org/multipage/forms.html#attr-form-autocomplete
     */
    public function autocomplete(bool $value = true): static
    {
        $new = clone $this;
        $new->attributes['autocomplete'] = $value ? 'on' : 'off';
        return $new;
    }

    /**
     * Entry list encoding type to use for form submission.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fs-enctype
     */
    public function enctype(?string $enctype): static
    {
        $new = clone $this;
        $new->attributes['enctype'] = $enctype;
        return $new;
    }

    /**
     * All characters are encoded before sending.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#form-submission-algorithm:attr-fs-enctype-urlencoded
     */
    public function enctypeApplicationXWwwFormUrlencoded(): static
    {
        return $this->enctype(self::ENCTYPE_APPLICATION_X_WWW_FORM_URLENCODED);
    }

    /**
     * The type that allows file `<input>` element(s) to upload file data.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#form-submission-algorithm:attr-fs-enctype-formdata
     */
    public function enctypeMultipartFormData(): static
    {
        return $this->enctype(self::ENCTYPE_MULTIPART_FORM_DATA);
    }

    /**
     * Sends data without any encoding at all. Not recommended.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#form-submission-algorithm:attr-fs-enctype-text
     */
    public function enctypeTextPlain(): static
    {
        return $this->enctype(self::ENCTYPE_TEXT_PLAIN);
    }

    /**
     * The method content attribute specifies how the form-data should be submitted.
     *
     * @param string|null $method The method attribute value.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fs-method
     */
    public function method(?string $method): static
    {
        $new = clone $this;
        $new->attributes['method'] = $method;
        return $new;
    }

    /**
     * A boolean attribute, which, if present, indicate that the form is not to be validated during submission.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fs-novalidate
     */
    public function noValidate(bool $noValidate = true): static
    {
        $new = clone $this;
        $new->attributes['novalidate'] = $noValidate;
        return $new;
    }

    /**
     * Browsing context for form submission.
     *
     * @param string|null $target The target attribute value.
     *
     * @see https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#attr-fs-target
     * @see https://html.spec.whatwg.org/multipage/browsers.html#valid-browsing-context-name-or-keyword
     */
    public function target(?string $target): static
    {
        $new = clone $this;
        $new->attributes['target'] = $target;
        return $new;
    }

    protected function prepend(): string
    {
        return $this->csrfToken !== null
            ? "\n" . Input::hidden($this->csrfName, $this->csrfToken)
            : '';
    }

    protected function getName(): string
    {
        return 'form';
    }
}
