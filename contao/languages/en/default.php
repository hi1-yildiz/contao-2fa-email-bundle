<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['MSC']['emailTwoFactor'] = 'Email two-factor authentication';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorExplain'] = 'A verification code will be sent to your email address each time you log in.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorSendCode'] = 'Send verification code';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorCodeWillBeSent'] = 'Please click "Send verification code", a code for the initial activation of two-factor authentication will be sent to %s.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorCodeSent'] = 'A verification code has been sent to %s.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorVerify'] = 'Verification code';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorVerifyHelp'] = 'Enter the 6-digit code that was sent to your email address.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorActive'] = 'Email two-factor authentication is active.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorResend'] = 'Resend code';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorExpired'] = 'The verification code has expired or is invalid. Please try again.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorSwitchToEmail'] = 'Switch to email authentication';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorSwitchToTotp'] = 'Switch to authenticator app';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorConfirmSwitch'] = 'This will disable your current two-factor method. Continue?';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorChoose'] = 'Choose your preferred two-factor authentication method:';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorMethodEmail'] = 'Email';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorMethodTotp'] = 'Authenticator app';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorEdit'] = 'Reconfigure';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorEnforced'] = 'For security reasons, you must enable two-factor authentication before you can continue.';
$GLOBALS['TL_LANG']['MSC']['passwordConfirm'] = 'Confirm with password';
$GLOBALS['TL_LANG']['MSC']['passwordConfirmError'] = 'The password you entered is incorrect.';
$GLOBALS['TL_LANG']['MSC']['emailTwoFactorIntro'] = '<p>Two options are available for two-factor authentication:</p><p><strong>1) Authenticator App</strong><br>Use an authenticator app (e.g. Google Authenticator, Microsoft Authenticator, Apple Passwords or similar). Once set up, the app generates a time-limited code that you enter when logging in. This method is considered particularly secure and works without an internet connection.</p><p><strong>2) One-time code via email</strong><br>Alternatively, you will receive a one-time verification code to your registered email address each time you log in. You then enter this code to complete the login. This option is easy to use but requires access to your email inbox.</p><p>Please choose the method that suits you best to enable two-factor authentication.</p><p>You can switch the active method at any time by opening your user profile in the top right corner and selecting &ldquo;Security&rdquo;. Please note that with the Authenticator App method, the configuration key changes each time it is deactivated.</p>';
