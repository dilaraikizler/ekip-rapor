#!/bin/zsh
cd -- "${0:A:h}"
exec ./laravel/bin/panel --browser
