# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

- chore[!!!]: drop support for PHP 8.2, the Composer plugin requires PHP 8.3 or higher

## [1.8.0] - 2026-11-26

- fix[!!!]: run `DuplicateValuesValidator` and `KeyNamingConventionValidator` only when `only` names them, a non-empty `skip` no longer switches them on and `skip: []` no longer runs every validator
- fix[!!!]: remove the unused `validators` and `parsers` configuration keys, a configuration file that sets one of them is rejected by the schema, and remove `addValidator()`, `setValidators()`, `getValidators()`, `addParser()`, `setParsers()` and `getParsers()` from `TranslationValidatorConfig`
- fix: apply `format` from the configuration file unless `--format` is given
- fix: apply `verbose` from the configuration file, `-q` and the `-v` options on the command line still take precedence

## [1.7.0] - 2026-11-25

- fix[!!!]: pair `messages.<locale>.*` style files and language directories (`en/`, `de/`) in auto-detection, so they are compared and report missing keys instead of ending in one-file sets
- fix[!!!]: reject `format: yaml` and `format: php` when the configuration is validated, only `cli`, `json` and `github` exist
- feat: add a GitHub Action and a GitLab CI template for running the PHAR in pipelines
- feat: warn about file sets that contain only one file, cross-file validators cannot check them
- fix: apply all configured `file-detectors` in the listed order, each detector only sees the files the previous ones did not pair
- fix: group files per directory for configured file detectors with `--recursive`
- fix: match `--exclude` patterns against names and paths relative to the scanned directory and do not traverse excluded directories
- fix: resolve flat translation keys that contain dots in YAML, JSON and PHP files instead of reporting them as empty
- fix: treat empty YAML files as having no keys instead of aborting with a TypeError
- fix: accept `format: github` in config files
- fix: make `paths` optional in the config schema when the paths are passed as arguments
- fix: validate `only` and `skip` from config files like the CLI options instead of ending in a fatal error
- fix: use the validator message in GitHub format annotations and write them raw, escaped like the actions toolkit
- fix: send logger warnings to the error output so they cannot corrupt JSON or GitHub output
- fix: sanitize file names and parser messages in CLI, JSON and log output (control characters, console markup, line breaks)
- fix: remove control characters from parser exception messages
- fix: pass action inputs through environment variables to avoid shell injection and disable glob expansion for validator arguments
- fix: set up PHP 8.4 before running the action in CI and docs
- chore(ci): restrict token permissions and pin actions by SHA
- chore(ci): attach PHAR to the release via gh CLI to stop a duplicate, asset-less release from being created
- chore(deps): allow PHP 8.6

## [1.6.0] - 2026-07-28

- feat[!!!]: skip KeyNamingConventionValidator by default (opt-in to reduce false positives)
- feat: provide a standalone PHAR distribution for CI and non-Composer projects
- perf: minor render and file-collection optimizations
- perf: dedupe render keys via hash set instead of in_array
- perf: memoize placeholder extraction per value
- perf: memoize segment convention detection
- perf: return bool from validator validate() instead of building issue arrays
- perf: reuse parser-read file content in encoding validation
- perf: scan each directory once and bucket files by parser
- perf: evict parser cache per file set to bound memory
- perf: cache validator severity and drop per-comparison reflection
- perf: memoize extractKeys() results in parsers
- perf: cache prepared XLIFF schema source per version
- perf: resolve XLIFF content via a memoized id map
- fix: reject DOCTYPE and disable network access in XLIFF parser to harden against XXE and entity-expansion attacks
- fix: skip translation files exceeding a size limit to prevent memory exhaustion
- fix: strip control characters and escape markup in CLI output to prevent terminal injection
- fix: harden system path safety check with boundary matching
- fix: do not follow symlinks during recursive file scan
- fix: reject invalid validator classes in --only/--skip options instead of silently ignoring them
- fix: exclude PHP config files from auto-detection to avoid accidental code execution
- fix: parse PHP translation files via AST instead of executing them to prevent remote code execution

## [1.5.0] - 2026-06-29

- feat: add target-language consistency check for XLIFF files (filename locale vs. declared target-language)
- fix: treat HTML void elements as self-closing in HtmlTagValidator
- chore[!!!]: drop PHP 8.1 and Symfony 5 support

## [1.4.0] - 2026-03-26

- feat: add XLIFF 2.x support to XliffParser

## [1.3.1] - 2025-10-27

- feat: add support for PHP 8.5
- feat: add support for Symfony 8
- refactor: enhance MismatchValidator to track empty files and improve key detection
- chore: replace inline release job with reusable workflow reference

## [1.3.0] - 2025-10-27

- feat[!!!]: skip DuplicateValuesValidator by default
- feat: add --exclude option to validate-translations command
- build: add php-cs-fixer-preset
- chore: update PHP version constraint to support 8.1 through 8.4
- chore: composer update

## [1.2.0] - 2025-08-04

- feat: add KeyCountValidator to warn about excessive translation keys
- feat: add KeyDepthValidator to warn about excessive nesting depth in translation keys

## [1.1.0] - 2025-07-29

- feat: add HtmlTagValidator for HTML tag consistency across translations
- feat: add KeyNamingConventionValidator with configurable naming conventions
- chore: replace inline CGL steps with reusable GitHub Actions workflow
- feat: enhance key naming validation to support mixed conventions and improve file path handling
- refactor: modernize codebase with PHP 8.1+ features
- fix: improve error handling in EncodingValidator
- docs: add console command documentation and improve validator descriptions
- fix: update XliffSchemaValidator to handle single error arrays and adjust related tests
- fix: enhance PrefixFileDetector to support common translation file patterns and update validation configuration
- feat: add GitHub Actions output format
- refactor: improve validation command orchestration by introducing ValidationOrchestrationService
- docs: add version hint for KeyNamingConventionValidator
- fix: improve key naming convention detection for dot notation
- refactor: clean up tests by removing redundant cases and improving validation logic
- feat[!!!]: update validation result type from WARNING to ERROR

## [1.0.3] - 2025-07-24

- build: raise phpstan to level 8
- fix: adjust version constraint for justinrainbow/json-schema in composer files

## [1.0.2] - 2025-07-24

- feat: add file headers to all PHP files for licensing and attribution
- build: add initial renovate configuration file
- fix: update dependencies and widen version constraints

## [1.0.1] - 2025-07-17

- fix: simplify getContentByKey method by removing unused attribute parameter

## [1.0.0] - 2025-07-15

- refactor: enhance validation output to differentiate between errors and warnings
- feat: implement ParserCache for caching parser instances and add cache statistics
- feat: add configuration files and schema validation for translation validator
- feat: enhance warning messages for strict mode in validation renderers
- refactor: rename SchemaValidator to XliffSchemaValidator and skip unsupported xliff version error
- feat: implement configuration factory and file reader for translation validator
- build: update test configurations for PHP 8.1, Symfony 5.x and Composer versions
- style: improve code formatting and readability across multiple files
- feat: add EmptyValuesValidator to detect empty or whitespace-only translation values
- feat: add PlaceholderConsistencyValidator for validating placeholder consistency across translation files
- feat: add support for JSON translation files and update validators
- feat: add support for PHP translation files and update validators
- feat: add EncodingValidator for file encoding and JSON syntax validation
- build: update phpstan configuration to level 7
- docs: update README to clarify translation validation features and improve formatting
- feat: add recursive option for validating translation files

## [0.5.0] - 2025-07-08

- refactor: enhance output rendering
- refactor: simplify validation process by introducing ValidationRun and FileSet classes
- feat: add validation statistics

## [0.4.0] - 2025-07-05

- feat: add skip/only options to command
- feat: add duplicate values validator
- fix: symfony dependency issue
- feat: improved output handling
- feat: add JSON output
- feat: introduce result type

## [0.3.0] - 2025-06-28

- feat: add Schema validator
- build: add CGL checks
- refactor: validators
- style: enhance console output
- feat: add Yaml support
- build: add unit tests

## [0.2.0] - 2025-06-24

- feat: add Duplicates and Mismatch validators

## [0.1.1] - 2025-06-15

- fix: update Symfony package versions to support 7.0

## [0.1.0] - 2025-05-28

Initial release

[1.3.0]: https://github.com/move-elevator/composer-translation-validator/compare/1.2.0...1.3.0
[1.2.0]: https://github.com/move-elevator/composer-translation-validator/compare/1.1.0...1.2.0
[1.1.0]: https://github.com/move-elevator/composer-translation-validator/compare/1.0.3...1.1.0
[1.0.3]: https://github.com/move-elevator/composer-translation-validator/compare/1.0.2...1.0.3
[1.0.2]: https://github.com/move-elevator/composer-translation-validator/compare/1.0.1...1.0.2
[1.0.1]: https://github.com/move-elevator/composer-translation-validator/compare/1.0.0...1.0.1
[1.0.0]: https://github.com/move-elevator/composer-translation-validator/compare/0.5.0...1.0.0
[0.5.0]: https://github.com/move-elevator/composer-translation-validator/compare/0.4.0...0.5.0
[0.4.0]: https://github.com/move-elevator/composer-translation-validator/compare/0.3.0...0.4.0
[0.3.0]: https://github.com/move-elevator/composer-translation-validator/compare/0.2.0...0.3.0
[0.2.0]: https://github.com/move-elevator/composer-translation-validator/compare/0.1.1...0.2.0
[0.1.1]: https://github.com/move-elevator/composer-translation-validator/compare/0.1.0...0.1.1
[0.1.0]: https://github.com/move-elevator/composer-translation-validator/tree/0.1.0
