#!/usr/bin/env bash

sudo mkdir -p /srv/logs/nginx/
sudo mkdir -p /srv/logs/app/
sudo mkdir -p /srv/nginx/sites/

sudo touch /srv/nginx/nginx.conf
sudo touch /srv/nginx/sites/ui.conf
sudo touch /srv/nginx/sites/api.conf

sudo mkdir -p /srv/storage/app/public
sudo mkdir -p /srv/storage/app/import
sudo mkdir -p /srv/storage/framework/cache/data
sudo mkdir -p /srv/storage/framework/sessions
sudo mkdir -p /srv/storage/framework/testing
sudo mkdir -p /srv/storage/framework/views
sudo mkdir -p /srv/storage/logs

sudo chmod 775 -R /srv/storage
sudo chmod 775 -R /srv/nginx
