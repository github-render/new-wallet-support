<?php

namespace Server\Services;

class Renderer
{

    public static function render($view, $data = [])
    {

        $path = HTML_DIR . '/' . ltrim($view, '/');

        if (!is_file($path)) {
            throw new \RuntimeException("Template not found: {$view}");
        }

        return self::interpolate(file_get_contents($path), self::globals($data));

    }

    public static function renderTemplate($name, $data = [])
    {

        $path = __DIR__ . '/Templates/' . ltrim($name, '/');

        if (!is_file($path)) {
            throw new \RuntimeException("Email template not found: {$name}");
        }

        return self::interpolate(file_get_contents($path), self::globals($data));

    }

    public static function interpolate($template, array $data)
    {

        $template = str_replace(["\r\n", "\r"], "\n", $template);

        return preg_replace_callback(
            '/\{\{\s*([A-Za-z_][A-Za-z0-9_]*)\s*(?:\|\s*(raw)\s*)?\}\}/',
            function ($matches) use ($data) {

                $key = $matches[1];

                if (!array_key_exists($key, $data)) {
                    return '';
                }

                $value = (string) $data[$key];

                if (isset($matches[2])) {
                    return $value;
                }

                return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            },
            $template
        );

    }

    public static function supports($template)
    {

        if (str_contains($template, '{%')) {
            return false;
        }

        preg_match_all('/\{\{.*?\}\}/s', $template, $tags);

        foreach ($tags[0] as $tag) {
            if (!preg_match('/^\{\{\s*[A-Za-z_][A-Za-z0-9_]*\s*(?:\|\s*raw\s*)?\}\}$/', $tag)) {
                return false;
            }
        }

        return true;

    }

    public static function table(array $row)
    {

        $html = '';

        $index = 1;

        foreach ($row as $key => $value) {

            $background = $index % 2 == 0 ? 'grey' : '';

            $html .= '<tr><td style="padding: 10px; background: ' . $background . ';">'
                . htmlspecialchars(mb_strtoupper((string) $key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '</td><td style="padding: 10px">'
                . htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '</td></tr>';

            $index++;

        }

        return $html;

    }

    private static function globals(array $data)
    {

        $data['NODE_NAME'] = node_env("NODE_NAME", "");

        $data['NODE_DOMAIN'] = node_env("NODE_DOMAIN", "");

        return $data;

    }

}
