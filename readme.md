### Initial build should probably do this
`docker build -t camagru:php_img .`

### Build and start:
`docker-compose up --build`

### Remove \<none\> stuff
`docker image prune`

### Show all docker images
`docker images`

### Maybe do this if you get that one error about something being an empty string or whatever
`docker-compose down --remove-orphans`

