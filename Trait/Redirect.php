<?php

namespace Traits;

/**
 * Редиректы
 */
trait Redirect
{
    /**
     * Редирект с помощью JS
     * @param mixed $path
     * @return void
     */
    public static function RedirectJS($path = "/admin.php"): void
    {
        echo "
		<script>
			window.location.href='$path'
		</script>
		";
    }

    /**
     * Редирект через HTTP header
     * @param string $path
     * @return void
     */
    public static function DefaultRedirect(string $path = "/admin.php"): void
    {
        header("Location: $path");
        exit;
    }
}
