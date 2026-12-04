<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html;

use Yiisoft\Json\Json;
use Yiisoft\Strings\Inflector;

/**
 * Aurelia - Helper for generating Aurelia 2 attributes
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Aurelia
{
    private const BINDING_COMMANDS = [
        'bind',
        'one-way',
        'two-way',
        'one-time',
        'trigger',
        'capture',
        'ref',
        'attr',
    ];

    private static ?Inflector $inflector = null;

    /**
     * Generates a string for custom attribute (options binding)
     * Usage: <button bleet-modal-trigger="id: myModal; url: /api/user/1;">
     *
     * @param array<string, mixed> $options
     * @return string
     */
    public static function attributesCustomAttribute(array $options): string
    {
        $parts = [];
        foreach ($options as $key => $value) {
            if ($value === null) {
                continue;
            }

            $bindingCommand = self::extractBindingCommand($key);
            if ($bindingCommand !== null) {
                $key = self::camelToKebab(self::getBaseName($key, $bindingCommand)) . '.' . $bindingCommand;
                if (is_bool($value) === true) {
                    $value = $value ? 'true' : 'false';
                } elseif (is_int($value) === true || is_float($value) === true) {
                    $value = Json::encode($value);
                } else {
                    $encoded = Json::encode($value);
                    $inner = substr($encoded, 1, -1);
                    $inner = str_replace("'", "\\'", $inner);
                    $value = "'" . $inner . "'";
                }
            } else {
                $key = self::camelToKebab($key);
                if (is_bool($value) === true) {
                    $value = $value ? 'true' : 'false';
                } else {
                    $value = (string) $value;
                    $value = str_replace(':', '\:', $value);
                    $value = str_replace(';', '\;', $value);
                }
            }
            $parts[] = $key . ': ' . $value;
        }
        return implode('; ', $parts) . ';';
    }

    /**
     * Generates an array of attributes for custom element (dedicated tag)
     * Usage: Html::tag('bleet-dialog', '', Aurelia::attributesCustomElement([...]))
     *
     * @param array<string, mixed> $options
     * @return array<string, string|bool>
     */
    public static function attributesCustomElement(array $options): array
    {
        $result = [];
        foreach ($options as $key => $value) {
            if ($value === null) {
                continue;
            }

            $bindingCommand = self::extractBindingCommand($key);
            if ($bindingCommand !== null) {
                $key = self::camelToKebab(self::getBaseName($key, $bindingCommand)) . '.' . $bindingCommand;
                if (is_bool($value) === true) {
                    $value = $value ? 'true' : 'false';
                } elseif(is_array($value) === true) {
                    $encoded = Json::encode($value);
                    $inner = str_replace("'", "\\'", $encoded);
                    $value = $inner;
                } elseif (is_int($value) === true || is_float($value) === true) {
                    $value = Json::encode($value);
                } else {
                    $encoded = Json::encode($value);
                    $inner = substr($encoded, 1, -1);
                    $inner = str_replace("'", "\\'", $inner);
                    $value = "'" . $inner . "'";
                }
            } else {
                $key = self::camelToKebab($key);
                if (is_bool($value) === true) {
                    $value = $value ? 'true' : 'false';
                } else {
                    $value = (string) $value;
                }
            }
            $result[$key] = $value;
        }
        return $result;
    }

    private static function extractBindingCommand(string $key): ?string
    {
        $bindingCommand = null;
        foreach (self::BINDING_COMMANDS as $command) {
            if ($bindingCommand === null && str_ends_with($key, '.' . $command) === true) {
                $bindingCommand = $command;
            }
        }
        return $bindingCommand;
    }

    private static function getBaseName(string $key, string $command): string
    {
        return substr($key, 0, -strlen('.' . $command));
    }

    private static function camelToKebab(string $input): string
    {
        if (self::$inflector === null) {
            self::$inflector = new Inflector();
        }
        return self::$inflector->pascalCaseToId($input, '-');
    }
}
