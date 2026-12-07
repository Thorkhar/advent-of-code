#!/bin/bash
cd "$(dirname "$0")"
php -d memory_limit=512M ./day-three/main.php
