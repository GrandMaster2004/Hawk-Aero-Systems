# Agri-Hawk Backend (Spring Boot)

This is a ready-to-run Spring Boot backend for the Agri-Hawk website forms. It provides endpoints:

- `POST /api/contact` — handles the site contact form (application/x-www-form-urlencoded)
- `POST /api/submit-demo` — handles demo modal requests (application/x-www-form-urlencoded)
- `POST /api/distributor` — handles distributor application (multipart/form-data, file optional)

Functionality:
- Stores submissions in MongoDB (`submissions` collection)
- Sends confirmation emails to the user and notifies the admin via SMTP (credentials referenced from included screenshot)

## Setup

1. Install Java 17+ and Maven.
2. Run MongoDB (default expects `mongodb://localhost:27017/agrihawk`) or set `MONGODB_URI` env var.
3. Set the mail password in env: `MAIL_PASSWORD` (do **not** commit password to repo).
4. Build and run:

```bash
mvn clean package
java -jar target/agri-hawk-backend-0.0.1-SNAPSHOT.jar
```

The server listens on port `5000` (configured in `application.properties`).

## Notes and credentials
The project includes the screenshot `credentials.jpg` (from the image you provided) inside the zip for reference. The SMTP host and username from the screenshot are pre-configured:
- SMTP host: `smtp.hawkaerosystem.co.uk`
- SMTP port: `465` (SSL)
- Username: `info@hawkaerosystem.co.uk`

Make sure the `MAIL_PASSWORD` environment variable contains the email account password before running.

## File uploads
Uploaded files from distributor applications are saved under `/tmp/agrihawk-uploads` by default (change `app.upload.dir` in `application.properties`).

