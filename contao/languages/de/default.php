<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['MSC']['emailTwoFactor'] = 'Zwei-Faktor-Authentifizierung per E-Mail';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorExplain'] = 'Bei jeder Anmeldung wird ein Bestätigungscode an Ihre E-Mail-Adresse gesendet.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorSendCode'] = 'Bestätigungscode senden';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorCodeWillBeSent'] = 'Bitte klicken Sie auf "Bestätigungscode senden", ein Code für die initiale Aktivierung der Zwei-Faktor-Authentifizierung wird an %s gesendet.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorCodeSent'] = 'Ein Bestätigungscode wurde an %s gesendet.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorVerify'] = 'Bestätigungscode';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorVerifyHelp'] = 'Geben Sie den 6-stelligen Code ein, der an Ihre E-Mail-Adresse gesendet wurde.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorActive'] = 'Die Zwei-Faktor-Authentifizierung per E-Mail ist aktiv.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorResend'] = 'Code erneut senden';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorExpired'] = 'Der Bestätigungscode ist abgelaufen oder ungültig. Bitte versuchen Sie es erneut.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorSwitchToEmail'] = 'Zu E-Mail-Authentifizierung wechseln';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorSwitchToTotp'] = 'Zu Authenticator-App wechseln';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorConfirmSwitch'] = 'Ihre aktuelle Zwei-Faktor-Methode wird deaktiviert. Fortfahren?';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorChoose'] = 'Wählen Sie Ihre bevorzugte Zwei-Faktor-Authentifizierungsmethode:';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorMethodEmail'] = 'E-Mail';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorMethodTotp'] = 'Authenticator-App';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorEdit'] = 'Neu konfigurieren';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorEnforced'] = 'Aus Sicherheitsgründen ist die Aktivierung der Zwei-Faktor-Authentifizierung zwingend erforderlich, bevor Sie fortfahren können.';
$GLOBALS['TL_LANG']['MSC']['passwordConfirm'] = 'Mit Passwort bestätigen';
$GLOBALS['TL_LANG']['MSC']['passwordConfirmError'] = 'Das eingegebene Passwort ist falsch.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorIntro'] = '<p>Für die Zwei-Faktor-Authentifizierung stehen Ihnen zwei Möglichkeiten zur Verfügung:</p><p><strong>1) Authenticator App</strong><br>Verwenden Sie eine Authenticator-App (z.&nbsp;B. Google Authenticator, Microsoft Authenticator, Apple Passwort oder ähnliche). Nach der Einrichtung generiert die App regelmäßig einen zeitlich begrenzten Code, den Sie beim Login eingeben. Diese Methode gilt als besonders sicher und funktioniert auch ohne Internetverbindung.</p><p><strong>2) Einmalcode per E-Mail</strong><br>Alternativ erhalten Sie bei jeder Anmeldung einen einmaligen Bestätigungscode an Ihre hinterlegte E-Mail-Adresse. Diesen Code geben Sie anschließend ein, um den Login abzuschließen. Diese Variante ist einfach zu nutzen, setzt jedoch Zugriff auf Ihr E-Mail-Postfach voraus.</p><p>Bitte wählen Sie die für Sie passende Methode, um die Zwei-Faktor-Authentifizierung zu aktivieren.</p><p>Sie haben die Möglichkeit die aktivierte Methode zu wechseln, rufen Sie dazu rechts oben Ihr Benutzerprofil und die Einstellung &bdquo;Sicherheit&ldquo; auf. Bitte beachten Sie, dass sich bei der Methode Authenticator App nach jedem Mal Deaktivieren der Konfigurationsschlüssel ändert.</p>';