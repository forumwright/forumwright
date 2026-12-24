# Settings of your own

Forumwright's settings come with it, in `vendor/forumwright/core/app-config`. To change one, make a file here with the same
name that holds only what you change. Updates never touch this folder.

```php
<?php // config/session.php

return ['lifetime' => 240];
```

A list, such as the hosts in `['a', 'b']`, is replaced as a whole: write all of it. Most settings are easier in the `.env` file.
