<?php
/**
 * MakoGlow — A dark theme inspired by the neon life-energy of a dystopian megacity.
 *
 * Palette reference:
 *   Background  →  Midnight steel  (#0d0d14, #10101c)
 *   Brand/Text  →  Mako emerald    (#00e676, #39ff80)
 *   Accent      →  Materia cyan    (#18ffff)
 *   Danger      →  Reactor red     (#ff5252)
 */

namespace Piwik\Plugins\MakoGlow;

use Piwik\Plugin;

class MakoGlow extends Plugin
{
    public function registerEvents()
    {
        return [
            'Theme.configureThemeVariables' => 'configureThemeVariables',
        ];
    }

    public function configureThemeVariables(Plugin\ThemeStyles $themeStyles)
    {
        // ── BACKGROUNDS ─────────────────────────────────────────────────────
        // Deep midnight — the lower plate darkness of a city that never sees sun
        $themeStyles->colorBackgroundBase          = '#0d0d14';
        $themeStyles->colorBackgroundContrast      = '#13131f';
        $themeStyles->colorBackgroundHighContrast  = '#070710';
        $themeStyles->colorBackgroundTinyContrast  = '#111120';
        $themeStyles->colorBackgroundLowContrast   = '#1c1c30';

        // ── TEXT ────────────────────────────────────────────────────────────
        // Mako-green phosphor glow on a dark terminal
        $themeStyles->colorText         = '#c8ffd4';   // soft readable green-white
        $themeStyles->colorTextLight    = '#80e8a0';   // mid green
        $themeStyles->colorTextLighter  = '#4dbb78';   // muted green
        $themeStyles->colorTextContrast = '#e0fff0';   // near-white with green tint

        // ── BRAND ───────────────────────────────────────────────────────────
        // The iconic Mako-energy green
        $themeStyles->colorBrand         = '#00e676';   // pure mako emerald
        $themeStyles->colorBrandContrast  = '#0d0d14';  // dark text on green buttons

        // ── LINK ────────────────────────────────────────────────────────────
        // Materia glow — cyan-electric
        $themeStyles->colorLink = '#18ffff';

        // ── GRAPH BASE ──────────────────────────────────────────────────────
        $themeStyles->colorBaseSeries = '#00e676';

        // ── HEADER ──────────────────────────────────────────────────────────
        // Deep Shinra-corporate midnight blue — a colour that hides intention
        $themeStyles->colorHeaderBackground = '#0a0f1e';
        $themeStyles->colorHeaderText       = '#00e676';

        // ── HEADLINES ───────────────────────────────────────────────────────
        $themeStyles->colorHeadlineAlternative = '#50fa7b';

        // ── BORDERS ─────────────────────────────────────────────────────────
        // Faint mako shimmer on the edges
        $themeStyles->colorBorder = '#1a3d2e';

        // ── CODE BLOCKS ─────────────────────────────────────────────────────
        // Green-on-black terminal aesthetic
        $themeStyles->colorCode           = '#39ff80';
        $themeStyles->colorCodeBackground = '#050a10';

        // ── MENU ────────────────────────────────────────────────────────────
        $themeStyles->colorMenuContrastText         = '#80e8a0';
        $themeStyles->colorMenuContrastTextSelected = '#c8ffd4';
        $themeStyles->colorMenuContrastTextActive   = '#18ffff';
        $themeStyles->colorMenuContrastBackground   = '#0d0d14';

        // ── WIDGETS ─────────────────────────────────────────────────────────
        $themeStyles->colorWidgetBackground             = '#10101c';
        $themeStyles->colorWidgetBorder                 = '#1a3d2e';
        $themeStyles->colorWidgetTitleText              = '#00e676';
        $themeStyles->colorWidgetTitleBackground        = '#0d0d14';
        $themeStyles->colorWidgetExportedBackgroundBase = '#13131f';

        // ── FOCUS RINGS ─────────────────────────────────────────────────────
        $themeStyles->colorFocusRing            = '#18ffff';
        $themeStyles->colorFocusRingAlternative = '#00e676';
    }
}
