<?php declare(strict_types=1);
/*
*   IFHub.club engine based on LiveStreet Engine
*   Copyright © 2026 Oreolek
*
*   GNU General Public License, version 2:
*   http://www.gnu.org/licenses/old-licenses/gpl-2.0.html
*/

/**
 * Отправка push-уведомлений (NextPush / Nextcloud) о новых постах и комментариях
 *
 * @package application.include
 */
class IfhubNotify
{
    /**
	 * Отправляет push-уведомление, см. конфиг module.ifhub.push_url
     *
     * @param string $sTitle Заголовок уведомления
     * @param string $sBody  Текст уведомления
     * @return void
     */
    public static function send($sTitle, $sBody)
    {
        $sUrl = Config::Get('module.ifhub.push_url');
        if (!$sUrl) {
            return;
        }
        $oCurl = curl_init($sUrl);
        curl_setopt_array(
            $oCurl,
            array(
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $sTitle . "\n" . $sBody,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 5,
            )
        );
        curl_exec($oCurl);
    }
}
