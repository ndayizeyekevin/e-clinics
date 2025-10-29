<?php
/**
 * emailTemplate.php
 *
 * Provides a reusable function to build full HTML email bodies
 * matching the E-Clinics template.
 *
 * Usage:
 *   require 'emailTemplate.php';
 *   $htmlBody = buildEmailTemplate(
 *       $config,
 *       $emailSubject,
 *       $receiverName,
 *       $emailBodyInner
 *   );
 */

/**
 * Builds the complete HTML email using the shared template.
 *
 * @param array  $config          Configuration array with keys:
 *                                - companyTagline
 *                                - supportAddress
 *                                - supportPhoneNumber
 *                                - footerEmail
 *                                - companyOfficialWebsite
 *                                - companyName
 *                                - facebook, twitter, instagram, linkedin
 *                                - systemDeveloper, systemDeveloperWebsite
 * @param string $emailSubject    The <title> and subject string
 * @param string $receiverName    Recipient's name, used in greeting
 * @param string $emailBodyInner  Inner HTML block (between header and footer)
 * @return string                 Full HTML email body
 */
function buildEmailTemplate(array $config, string $emailSubject, string $receiverName, string $emailBodyInner): string {
    $currentYear     = date('Y');
    $companyLocation = $config['companyLocation'];
    $greetingHtml = '';
    if (trim($receiverName) !== '') {
        // only show “Hello X,” when name is non-empty
        $greetingHtml = "<h2 style=\"color:#054866;\">Hello "
                      . htmlspecialchars($receiverName)
                      . ",</h2>";
    }

    // Final assembly
    $emailBody = <<<HTML
  <!DOCTYPE html>
  <html>
  <head>
    <meta charset="UTF-8">
    <title>{$emailSubject}</title>
    <style>
      .container, header, footer {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        margin: 0 auto;
        padding: 20px;
        width: 600px;
      }
      header, footer {
        padding: 20px;
        background-color: #000000;
        border-bottom: 1px solid #ccc;
      }
      .container {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }
      h1 {
        color: #0d6efd;
        font-size: 2rem;
      }
      h2 {
        color: #0d6efd;
      }
      a {
        color: #0d6efd !important;
        text-decoration: none;
      }
      a:hover {
        text-decoration: underline;
      }
      hr {
        border: none;
        border-top: 1px solid #ccc;
        margin: 30px 0;
      }
      footer {
        color: #ffffff;
        font-size: 0.9em;
        text-align: center;
      }
      .btn {
        display: inline-block;
        padding: 10px 20px;
        background-color: #0d6efd;
        color: #ffffff !important;
        text-decoration: none;
        border-radius: 5px;
      }
      .btn:hover {
        box-shadow: 0 2px 5px rgba(0,0,0,0.2) !important;
      }
    </style>
  </head>
  <body>
    <header>
      <img src="cid:logo_cid" width="40%" alt="Logo">
      <h1 style="text-align:center; color: #ffffff!important">{$config['companyTagline']}</h1>
    </header>

    <div class="container">
      
 
      {$greetingHtml}
    


      {$emailBodyInner}
      <hr>
      <p style="color:#666; font-size:0.9em;">
        If you did not request this email, please ignore it.
      </p>
      <p>
        We will never ask for your password or personal information via email.
      </p>
      <p>
        If you have any questions, contact us at 
        <a href="mailto:{$config['supportAddress']}" style="color: #0d6efd;">
          {$config['supportAddress']}
        </a> or call {$config['supportPhoneNumber']}.
      </p>
      <p>
        Best regards,<br>
        <strong>E-Clinics Team</strong>
      </p>
    </div>

    <footer>
      <p>{$companyLocation}</p>
      <p>For further inquiries:
        <br>
        E-mail: <a href="mailto:{$config['footerEmail']}">{$config['footerEmail']}</a> |
        Phone: <a href="tel:{$config['supportPhoneNumber']}">{$config['supportPhoneNumber']}</a>
      </p>
      <p style="color: #ffffff;">
        For more information, visit:
        <a href="{$config['companyOfficialWebsite']}" target="_blank">
          {$config['companyName']}
        </a>
      </p>
      <p style="color: #ffffff;">
        Follow us:
        <a href="{$config['facebook']}" target="_blank">Facebook</a> |
        <a href="{$config['twitter']}" target="_blank">Twitter</a> |
        <a href="{$config['instagram']}" target="_blank">Instagram</a> |
        <a href="{$config['linkedin']}" target="_blank">LinkedIn</a>
      </p>
      <p style="color: #ffffff;">&copy; {$currentYear} {$config['companyName']}. All rights reserved.</p>
      <p style="color: #ffffff;">
        Powered by
        <a href="{$config['systemDeveloperWebsite']}" target="_blank" style="color: #ffffff;">
          {$config['systemDeveloper']}
        </a>
      </p>
      <p style="color: #ffffff;">
        This email is generated automatically. Please do not reply.
      </p>
      <p style="color: #ffffff;">
        <strong style="color: #dc3545;">Disclaimer:</strong>
        This email contains sensitive information. If you are not the intended recipient, please delete it immediately.
      </p>
    </footer>
  </body>
  </html>
  HTML;

    return $emailBody;
}
