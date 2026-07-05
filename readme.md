# JLM theme for OJS 3.x

<img src="docs/assets/icon.png" alt="JLM theme" width="200" align="right">

A child theme for [Open Journal Systems 3.x](https://openjournalsystems.com/) that gives a scholarly journal the typography it deserves. It swaps the default theme's Noto/Lato stack for the JLM family — Head, Text, Small, Mono, Sans, and a logo face — and restyles the article, issue, and submission pages around them.

Built for the [Journal of Language Modelling](https://jlm.ipipan.waw.pl/). Work in progress, and stable enough to run a journal on.

## Install

The theme ships as a plugin. Two ways in:

- **From the tarball.** In OJS, go to *Settings → Website → Plugins → Upload A New Plugin* and upload `jlmTheme.tar.gz`. Then *Settings → Website → Appearance → Theme* and pick **JLM**.
- **By hand.** Copy the `jlmTheme/` directory into your OJS install at `plugins/themes/jlmTheme/`, then enable it under *Appearance → Theme*.

The theme sets the OJS default theme as its parent, so that plugin must stay enabled.

## Customise

All the knobs live in one file: [`jlmTheme/styles/variables.less`](jlmTheme/styles/variables.less). Colours, spacing, the type scale, and the font stacks are declared there and nowhere else, so a change is a one-line edit:

```less
@bg-base : #000a41; // header accent
@accent  : #7d000d; // links, highlights
@base    : 14px;    // baseline for the whole vertical rhythm
```

OJS compiles the LESS for you on save — there is no build step to run and no CSS to commit. The web fonts are defined in [`jlmTheme/fonts/index.less`](jlmTheme/fonts/index.less) and served as WOFF2 from the theme's `fonts/` directory.

## Validate the LESS

You do not need this to use the theme — OJS handles compilation. But if you are editing the styles and want to catch a stray brace before it reaches a journal:

```bash
npm install --global less@4
lessc --modify-var='font-path=fonts/' jlmTheme/fonts/index.less /dev/null
cat .github/ci/pkp-stub.less jlmTheme/styles/index.less > /tmp/jlm.less
lessc --include-path=jlmTheme/styles /tmp/jlm.less /dev/null
```

The second command borrows a small stub ([`.github/ci/pkp-stub.less`](.github/ci/pkp-stub.less)) for the handful of variables and mixins the parent OJS theme supplies at runtime. CI runs exactly these two checks on every push.

To rebuild the distributable tarball after editing the theme, run `./ziptheme.command`.

## Compatibility

Targets OJS 3.x. The reported plugin version is `1.0.4.4`; the current release tag follows the semver `vX.Y.Z` scheme in git.

## Licenses

The LESS/CSS/PHP code is [GPLv2](./LICENSE). The fonts are [OFL](https://scripts.sil.org/OFL). The theme carries code from the [Manuscript theme](https://github.com/NateWr/defaultManuscript), the [OJS default theme](https://github.com/pkp/ojs), and the [PKP Web Application Library](https://github.com/pkp/pkp-lib).

## Contributors

- [Adam Twardoch](https://github.com/twardoch/) ([@twardoch](https://github.com/twardoch))
- Nate Wright ([@NateWr](https://github.com/NateWr), [PKP](https://pkp.sfu.ca/))
- Stefan Weil ([@stweil](https://github.com/stweil), [UB Mannheim](https://www.bib.uni-mannheim.de/))
