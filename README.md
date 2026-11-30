# Northstar Program Application

A responsive registration form built with PHP, HTML, CSS, JavaScript, and jQuery. Submissions are validated in the browser and on the server, then displayed as a formatted confirmation page. This demo does not save submitted information.

## Run locally

Requires PHP 8.1 or later:

```powershell
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000).

## Deploy to Render

The included `Dockerfile` and `render.yaml` configure this app as a Render web service.

1. Push this project folder to a GitHub repository.
2. In Render, choose **New → Blueprint**, connect the repository, and select `render.yaml`.
3. Confirm creation of the `northstar-registration` web service. Render will build the PHP/Apache image and provide a public URL when deployment finishes.

The form only renders a confirmation for the current request. Add a database and appropriate privacy/retention controls before collecting real applicant data.
