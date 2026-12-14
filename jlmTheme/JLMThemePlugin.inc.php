<?php

/**
 * @file plugins/themes/default/JLMThemePlugin.inc.php
 *
 * Copyright (c) 2020 Adam Twardoch
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v2. For full terms see the file docs/COPYING.
 *
 * @class JLMThemePlugin
 * @ingroup plugins_themes_jlmTheme
 *
 * @brief JLM theme
 */
import('lib.pkp.classes.plugins.ThemePlugin');

class JLMThemePlugin extends ThemePlugin
{
    /**
     * Initialize the theme's styles, scripts and hooks. This is only run for
     * the currently active theme.
     *
     * @return null
     */
    public function init()
    {
        // Initialize the parent theme
        $this->setParent('defaultthemeplugin');

        // Start with a fresh array of additionalLessVariables so that we can
        // ignore those added by the parent theme. This gets rid of @font
        // variable overrides from the typography option
        $additionalLessVariables = array();

        // Remove the typography options of the parent theme.
        // `removeOption` was introduced in OJS 3.0.2
        if (method_exists($this, 'removeOption')) {
            $this->removeOption('typography');
            $this->removeOption('accentColour');
            $this->removeOption('baseColour');
            $this->removeOption('useHomepageImageAsHeader');
        }

        // Dequeue any fonts loaded by parent theme
        // `removeStyle` was introduced in OJS 3.0.2
        if (method_exists($this, 'removeStyle')) {
            $this->removeStyle('fontNotoSans');
            $this->removeStyle('fontNotoSerif');
            $this->removeStyle('fontNotoSansNotoSerif');
            $this->removeStyle('fontLato');
            $this->removeStyle('fontLora');
            $this->removeStyle('fontLoraOpenSans');
            $this->removeStyle('fontNotoSerif');
            $this->removeStyle('fontNotoSerif');
            $this->removeStyle('fontNotoSerif');
            $this->removeStyle('fontNotoSerif');
            $this->removeStyle('fontNotoSerif');
        }

        $this->modifyStyle('stylesheet', array('addLessVariables' => join('', $additionalLessVariables)));

        // Load jQuery from a CDN or, if CDNs are disabled, from a local copy.
        $min = Config::getVar('general', 'enable_minified') ? '.min' : '';
        $request = Application::getRequest();
        if (Config::getVar('general', 'enable_cdn')) {
            $jquery = '//ajax.googleapis.com/ajax/libs/jquery/' . CDN_JQUERY_VERSION . '/jquery' . $min . '.js';
            $jqueryUI =
                '//ajax.googleapis.com/ajax/libs/jqueryui/' . CDN_JQUERY_UI_VERSION . '/jquery-ui' . $min . '.js';
        } else {
            // Use OJS's built-in jQuery files
            $jquery = $request->getBaseUrl() . '/lib/pkp/lib/vendor/components/jquery/jquery' . $min . '.js';
            $jqueryUI = $request->getBaseUrl() . '/lib/pkp/lib/vendor/components/jqueryui/jquery-ui' . $min . '.js';
        }
        // Use an empty `baseUrl` argument to prevent the theme from looking for
        // the files within the theme directory
        $this->addScript('jQuery', $jquery, array('baseUrl' => ''));
        $this->addScript('jQueryUI', $jqueryUI, array('baseUrl' => ''));
        $this->addScript(
            'jQueryTagIt',
            $request->getBaseUrl() . '/lib/pkp/js/lib/jquery/plugins/jquery.tag-it.js',
            array('baseUrl' => ''),
        );

        // Load Bootstrap
        //$this->addScript('bootstrap', 'bootstrap/js/bootstrap.min.js');

        // Determine the path to the fonts
        $this->addStyle('jlm-fonts', 'fonts/index.less');
        $fontPath = Application::getRequest()->getBaseUrl() . '/' . $this->getPluginPath() . '/fonts/';
        $this->modifyStyle('jlm-fonts', ['addLessVariables' => '@font-path:"' . $fontPath . '";']);
        //$this->modifyStyle('stylesheet', array('addLess' => array('fonts/index.less')));

        // Add custom styles
        $this->modifyStyle('stylesheet', array('addLess' => array('styles/index.less')));
        //$this->addStyle('jlm-styles', 'styles/jlm/index.less');

        // Add navigation menu areas for this theme
        $this->addMenuArea(array('primary', 'user'));
    }

    /**
     * Get the display name of this plugin
     * @return string
     */
    function getDisplayName()
    {
        return __('plugins.themes.jlmTheme.name');
    }

    /**
     * Get the description of this plugin
     * @return string
     */
    function getDescription()
    {
        return __('plugins.themes.jlmTheme.description');
    }
}
