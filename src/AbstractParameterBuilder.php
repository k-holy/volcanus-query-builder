<?php
/**
 * Volcanus libraries for PHP 8.3~
 *
 * @copyright k-holy <k.holy74@gmail.com>
 * @license The MIT License (MIT)
 */

namespace Volcanus\QueryBuilder;

/**
 * パラメータビルダ抽象クラス
 *
 * @author k_horii@rikcorp.jp
 */
abstract class AbstractParameterBuilder implements ParameterBuilderInterface
{

    /**
     * 値を1ビットの数値を表すSQLパラメータ値に変換します。
     *
     * @param int|float|string $value 値
     * @return string 変換結果
     */
    public function toInt1(mixed $value): string
    {
        return $this->toIntLiteral($value, '-128', '127');
    }

    /**
     * 値を2ビットの数値を表すSQLパラメータ値に変換します。
     *
     * @param int|float|string $value 値
     * @return string 変換結果
     */
    public function toInt2(mixed $value): string
    {
        return $this->toIntLiteral($value, '-32768', '32767');
    }

    /**
     * 値を3ビットの数値を表すSQLパラメータ値に変換します。
     *
     * @param int|float|string $value 値
     * @return string 変換結果
     */
    public function toInt3(mixed $value): string
    {
        return $this->toIntLiteral($value, '-8388608', '8388607');
    }

    /**
     * 値を4ビットの数値を表すSQLパラメータ値に変換します。
     *
     * @param int|float|string $value 値
     * @return string 変換結果
     */
    public function toInt4(mixed $value): string
    {
        return $this->toIntLiteral($value, '-2147483648', '2147483647');
    }

    /**
     * 値を8ビットの数値を表すSQLパラメータ値に変換します。
     *
     * @param int|float|string $value 値
     * @return string 変換結果
     */
    public function toInt8(mixed $value): string
    {
        return $this->toIntLiteral($value, '-9223372036854775808', '9223372036854775807');
    }


    /**
     * 値を整数のSQLリテラルに変換します。
     * 整数として解釈できない値は、SQLインジェクションを防ぐため例外とします。
     *
     * @param mixed $value 値
     * @param string $min QueryBuilder::MIN に対応する値
     * @param string $max QueryBuilder::MAX に対応する値
     * @return string
     * @throws \InvalidArgumentException 整数として解釈できない値の場合
     */
    protected function toIntLiteral(mixed $value, string $min, string $max): string
    {
        // 文字列に変換できるオブジェクト (フォーム要素など) は、文字列として検証する
        if ($value instanceof \Stringable) {
            $value = (string)$value;
        }
        if (!isset($value)) {
            return 'NULL';
        }
        if (is_int($value)) {
            return (string)$value;
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_string($value)) {
            if (strlen($value) === 0) {
                return 'NULL';
            }
            // 文字列 'NULL' は従来どおりSQLのNULLとして扱う (Facade::whereExpressions() の IS NULL 条件)
            if (strcasecmp($value, 'NULL') === 0) {
                return 'NULL';
            }
            if ($value === QueryBuilder::MIN) {
                return $min;
            }
            if ($value === QueryBuilder::MAX) {
                return $max;
            }
            if (preg_match('/\A\s*([+-]?\d+)\s*\z/', $value, $matches)) {
                return $matches[1];
            }
            if (!is_numeric($value)) {
                throw new \InvalidArgumentException(
                    sprintf('The value "%s" is not a valid integer.', $value)
                );
            }
            $value = (float)$value;
        }
        if (is_float($value)) {
            // NAN/INF は文字列に変換すると PHP 8.5 で警告になるため、メッセージに値を含めない
            if (!is_finite($value)) {
                throw new \InvalidArgumentException(
                    'The value is not a finite number.'
                );
            }
            if ($value < PHP_INT_MIN || $value >= PHP_INT_MAX) {
                throw new \InvalidArgumentException(
                    sprintf('The value "%s" is out of integer range.', $value)
                );
            }
            return (string)(int)$value;
        }
        throw new \InvalidArgumentException(
            sprintf('The value is invalid for integer, type:%s', get_debug_type($value))
        );
    }

    /**
     * 値を浮動小数点数のSQLリテラルに変換します。
     * 数値として解釈できない値は、SQLインジェクションを防ぐため例外とします。
     *
     * @param mixed $value 値
     * @param string $min QueryBuilder::MIN に対応する値
     * @param string $max QueryBuilder::MAX に対応する値
     * @return string
     * @throws \InvalidArgumentException 数値として解釈できない値の場合
     */
    protected function toFloatLiteral(mixed $value, string $min, string $max): string
    {
        // 文字列に変換できるオブジェクト (フォーム要素など) は、文字列として検証する
        if ($value instanceof \Stringable) {
            $value = (string)$value;
        }
        if (!isset($value)) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value) || is_float($value)) {
            // NAN/INF は文字列に変換すると PHP 8.5 で警告になるため、メッセージに値を含めない
            if (is_float($value) && !is_finite($value)) {
                throw new \InvalidArgumentException(
                    'The value is not a finite number.'
                );
            }
            return (string)floatval($value);
        }
        if (is_string($value)) {
            if (strlen($value) === 0) {
                return 'NULL';
            }
            // 文字列 'NULL' は従来どおりSQLのNULLとして扱う (Facade::whereExpressions() の IS NULL 条件)
            if (strcasecmp($value, 'NULL') === 0) {
                return 'NULL';
            }
            if ($value === QueryBuilder::MIN) {
                return $min;
            }
            if ($value === QueryBuilder::MAX) {
                return $max;
            }
            if (is_numeric($value)) {
                return trim($value);
            }
            throw new \InvalidArgumentException(
                sprintf('The value "%s" is not a valid number.', $value)
            );
        }
        throw new \InvalidArgumentException(
            sprintf('The value is invalid for float, type:%s', get_debug_type($value))
        );
    }


    /**
     * 値が有限の数値 (NAN/INF を除く数値または数値文字列) かどうかを返します。
     *
     * @param mixed $value 値
     * @return bool
     */
    protected function isFiniteNumeric(mixed $value): bool
    {
        if (is_float($value)) {
            return is_finite($value);
        }
        return is_int($value) || (is_string($value) && is_numeric($value));
    }

    /**
     * 文字列としてクォートする値を検証して文字列で返します。
     *
     * @param mixed $value 値
     * @return string
     * @throws \InvalidArgumentException 文字列に変換できない値の場合
     */
    protected function toQuotableString(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }
        if (is_int($value)) {
            return (string)$value;
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        // NAN/INF は文字列に変換すると PHP 8.5 で警告になるため受け付けない
        if (is_float($value)) {
            if (!is_finite($value)) {
                throw new \InvalidArgumentException('The value is not a finite number.');
            }
            return (string)$value;
        }
        if ($value instanceof \Stringable) {
            return (string)$value;
        }
        throw new \InvalidArgumentException(
            sprintf('The value is invalid for text, type:%s', get_debug_type($value))
        );
    }

}
