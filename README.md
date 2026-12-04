# Volcanus_QueryBuilder

[![Latest Stable Version](https://poser.pugx.org/volcanus/query-builder/v/stable.png)](https://packagist.org/packages/volcanus/query-builder)
[![Continuous Integration](https://github.com/k-holy/volcanus-query-builder/actions/workflows/ci.yml/badge.svg)](https://github.com/k-holy/volcanus-query-builder/actions/workflows/ci.yml)

[Volcanus_Database](https://github.com/k-holy/volcanus-database) と組み合わせて、テーブルのメタデータ（カラムの型）を元にSQLを組み立てるPHPクラスライブラリです。
値はカラムの型に応じてSQLリテラルに変換されます（MySQL / SQLite に対応）。

## 対応環境

* PHP 8.3以降（8.3 / 8.4 / 8.5 で動作確認）
* volcanus/database 3.2以降

## 注意点

* 数値型のカラムに数値として解釈できない値を指定した場合は `InvalidArgumentException` が発生します。文字列の値はエスケープされます。
* 数値型のカラムおよび座標値には、文字列に変換できるオブジェクト (`\Stringable`) も指定できます。文字列に変換した値を数値として検証します (3.2.1 以降)。
* `whereExpressions()` / `parameters()` で、キーの先頭に `#` (`QueryBuilder::PREFIX_NO_CONVERT`) を付けた値は変換されずにそのままSQLに埋め込まれます。また `orderByExpressions()` で「カラム名 + ASC/DESC」の形式に一致しない値もそのまま埋め込まれます。リクエストパラメータ等の外部入力をキーや並び順に直接渡さないでください。

