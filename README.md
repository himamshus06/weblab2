# Student application form

A responsive online application form built with HTML, CSS, JavaScript, jQuery, and PHP. Submissions are validated on the server and displayed as a formatted, printable application record. The demo does not store submissions.

## Application flow

1. The applicant enters contact details, a program and study preferences, and a short statement.
2. PHP validates the submitted values and safely formats them as a preview.
3. The applicant can print the preview or start again. The form does not submit to an institution or save data.

## Run locally

Use PHP 8.3 or later with its built-in web server:

```sh
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000). jQuery and the typefaces load from their public CDNs.

Or run the included container:

```sh
docker build -t student-application-form .
docker run --rm -p 8000:10000 student-application-form
```

## Deploy to Render

The included `Dockerfile` and `render.yaml` configure a PHP/Apache web service.

1. Push this project to a GitHub repository.
2. In Render, choose **New** → **Blueprint** and connect that repository.
3. Review the `student-application-form` web service. The Blueprint selects Render's free compute plan; deploy it.
4. Open the public URL Render provides.

Free Render services spin down after 15 minutes without traffic, so the first visit after inactivity can take about a minute to load.
No live URL is available yet: publishing requires connecting this repository to a Render account.
