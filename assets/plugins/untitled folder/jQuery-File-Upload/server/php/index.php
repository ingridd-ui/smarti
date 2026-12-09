<?php
// Désactivé pour raisons de sécurité : exemple Blueimp exposé (CVE-2018-9206 / AUD-02)
http_response_code(403);
exit('Forbidden');
