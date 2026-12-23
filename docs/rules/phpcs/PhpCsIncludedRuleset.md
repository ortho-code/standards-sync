<!-- Generated from the rule library and scenario suite — do not edit. Regenerate: composer app-generate-rule-catalog -->

# PhpCsIncludedRuleset

Ensures the phpcs config references a given ruleset with a `<rule ref>`, as a targeted edit that leaves the rest of the file untouched. A missing reference takes the place of one no standard declares any more, and otherwise goes right after the reference declared before it, or before the config's first rule when it is the first, so every rule the project sets after the references can override what they configure; a config without rules gains it before its closing tag, and a project without a phpcs config gets one created, holding just the references. The reference starts with "./": phpcs resolves only that form against the config's own folder, and any other relative path against the working directory. Declarations of included rulesets combine in declaration order, a ruleset declared twice counting once; a reference declared at an earlier sync and declared by nobody now is retracted, and every other rule is the project's and stays.

Declared as:

```php
return SyncConfig::create()->withRuleSet(new class extends ComposableRuleSet {
    public function __construct()
    {
        $this->addRule(new PhpCsIncludedRuleset(ruleset: 'vendor/acme/standards/phpcs/ruleset.xml'));
    }
});
```

…which reports as: *Ensures the phpcs config references "./vendor/acme/standards/phpcs/ruleset.xml".*

## A project without a config gets one created

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/from-scratch`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/from-scratch)

**Creates** `phpcs.xml`:

```xml
<?xml version="1.0"?>
<ruleset name="project">
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
</ruleset>
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml"
            ]
        }
    }
}
```

## A config with rules gains the reference before its first rule, so its own settings override the ruleset's

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/inserts-before-the-first-rule`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/inserts-before-the-first-rule)

**Before** — `phpcs.xml.dist`:

```xml
<?xml version="1.0"?>
<ruleset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" name="acme-plugin"
         xsi:noNamespaceSchemaLocation="https://raw.githubusercontent.com/PHPCSStandards/PHP_CodeSniffer/master/phpcs.xsd">

    <description>The plugin's own checks</description>

    <file>src</file>
    <file>acme-plugin.php</file>

    <arg name="extensions" value="php"/>
    <arg name="basepath" value="."/>

    <!-- Documentation checks, off for now. -->
    <!--<rule ref="WordPress-Docs"/>-->

    <config name="minimum_wp_version" value="6.0"/>

    <rule ref="WordPress.WP.I18n">
        <properties>
            <property name="text_domain" type="array">
                <element value="acme-plugin"/>
            </property>
        </properties>
    </rule>

    <rule ref="WordPress.NamingConventions.PrefixAllGlobals">
        <properties>
            <property name="prefixes" type="array">
                <element value="acme"/>
            </property>
        </properties>
    </rule>

</ruleset>
```

**After:**

```xml
<?xml version="1.0"?>
<ruleset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" name="acme-plugin"
         xsi:noNamespaceSchemaLocation="https://raw.githubusercontent.com/PHPCSStandards/PHP_CodeSniffer/master/phpcs.xsd">

    <description>The plugin's own checks</description>

    <file>src</file>
    <file>acme-plugin.php</file>

    <arg name="extensions" value="php"/>
    <arg name="basepath" value="."/>

    <!-- Documentation checks, off for now. -->
    <!--<rule ref="WordPress-Docs"/>-->

    <config name="minimum_wp_version" value="6.0"/>

    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
    <rule ref="WordPress.WP.I18n">
        <properties>
            <property name="text_domain" type="array">
                <element value="acme-plugin"/>
            </property>
        </properties>
    </rule>

    <rule ref="WordPress.NamingConventions.PrefixAllGlobals">
        <properties>
            <property name="prefixes" type="array">
                <element value="acme"/>
            </property>
        </properties>
    </rule>

</ruleset>
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml"
            ]
        }
    }
}
```

## A config without rules gains the reference before its closing tag, indented like its last child

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/inserts-into-a-config-without-rules`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/inserts-into-a-config-without-rules)

**Before** — `phpcs.xml.dist`:

```xml
<?xml version="1.0"?>
<ruleset name="acme">
	<file>src</file>
</ruleset>
```

**After:**

```xml
<?xml version="1.0"?>
<ruleset name="acme">
	<file>src</file>
	<rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
</ruleset>
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml"
            ]
        }
    }
}
```

## A reference the project placed after its own rules stays where it is

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/already-referenced`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/already-referenced)

`phpcs.xml.dist` **stays byte-identical**:

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="Generic.Commenting.Todo"/>
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
</ruleset>
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml"
            ]
        }
    }
}
```

## A moved ruleset replaces its predecessor in place, keeping the line's comment

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/replaces-a-moved-ruleset-in-place`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/replaces-a-moved-ruleset-in-place)

**Before** — `phpcs.xml.dist`:

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="./vendor/acme/standards/ruleset.xml"/> <!-- the org ruleset -->
    <rule ref="Generic.Commenting.Todo"/>
</ruleset>
```

**After:**

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/> <!-- the org ruleset -->
    <rule ref="Generic.Commenting.Todo"/>
</ruleset>
```

**Before** — `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/ruleset.xml"
            ]
        }
    }
}
```

**After:**

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml"
            ]
        }
    }
}
```

## A ruleset no standard declares any more is retracted, and the project's rules stay

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/retracts-a-ruleset-no-longer-declared`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/retracts-a-ruleset-no-longer-declared)

**Before** — `phpcs.xml.dist`:

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
    <rule ref="./vendor/acme/standards/phpcs/strict.xml"/>
    <rule ref="Generic.Commenting.Todo"/>
</ruleset>
```

**After:**

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
    <rule ref="Generic.Commenting.Todo"/>
</ruleset>
```

**Before** — `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml",
                "./vendor/acme/standards/phpcs/strict.xml"
            ]
        }
    }
}
```

**After:**

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml"
            ]
        }
    }
}
```

Declared as:

```php
// A framework standard declared beside the tier references its own ruleset after the tier's, so its settings win over the tier's.
return SyncConfig::create()
    ->withRuleSet(new class extends ComposableRuleSet {
        public function __construct()
        {
            $this->addRule(new PhpCsIncludedRuleset(ruleset: 'vendor/acme/standards/phpcs/ruleset.xml'));
        }
    })
    ->withRuleSet(new class extends ComposableRuleSet {
        public function __construct()
        {
            $this->addRule(new PhpCsIncludedRuleset(ruleset: 'vendor/acme/framework/phpcs/ruleset.xml'));
        }
    });
```

…which report as:

- *Ensures the phpcs config references "./vendor/acme/standards/phpcs/ruleset.xml".*
- *Ensures the phpcs config references "./vendor/acme/framework/phpcs/ruleset.xml".*

## A second declaration references its ruleset right after the first

Fixture: [`tests/Scenario/PhpCs/IncludedRuleset/fixtures/merges-a-second-declaration`](../../../tests/Scenario/PhpCs/IncludedRuleset/fixtures/merges-a-second-declaration)

**Before** — `phpcs.xml.dist`:

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
    <rule ref="Generic.Commenting.Todo"/>
</ruleset>
```

**After:**

```xml
<?xml version="1.0"?>
<ruleset name="acme">
    <rule ref="./vendor/acme/standards/phpcs/ruleset.xml"/>
    <rule ref="./vendor/acme/framework/phpcs/ruleset.xml"/>
    <rule ref="Generic.Commenting.Todo"/>
</ruleset>
```

**Creates** `standards-sync.lock`:

```
{
    "_readme": [
        "Written by standards-sync: the entries the standards declared at the last sync, so the next sync can retract any they stop declaring.",
        "Commit this file; do not edit it."
    ],
    "files": {
        "phpcs.xml.dist": {
            "rule": [
                "./vendor/acme/standards/phpcs/ruleset.xml",
                "./vendor/acme/framework/phpcs/ruleset.xml"
            ]
        }
    }
}
```
