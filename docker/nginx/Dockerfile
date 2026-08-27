# syntax=docker/dockerfile:1

FROM nginx:1.27-alpine AS prod

COPY docker/nginx/ecs.conf /etc/nginx/conf.d/default.conf
