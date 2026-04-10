# License Protection Setup

This build uses a signed-license model designed for public GitHub repositories.
The application contains only the public key for verification.
You keep the private signing key outside GitHub.

## 1) Generate key pair (one-time)

```bash
php tools/generate_license_keys.php
```

This creates:
- `config/license_public.pem` -> commit this file
- `tools/SELLER_PRIVATE_KEY_DO_NOT_COMMIT.pem` -> DO NOT commit this file

## 2) Create a customer license

Example for localhost/XAMPP:

```bash
php tools/sign_license.php \
  --private=tools/SELLER_PRIVATE_KEY_DO_NOT_COMMIT.pem \
  --customer="Demo Client" \
  --license="DEMO-LOCAL-001" \
  --hosts="localhost,127.0.0.1" \
  --request-codes="PASTE_REQUEST_CODE_HERE" \
  --days=365 \
  --output=license-demo.json
```

## 3) Activate the app

Open the application and go to the activation page.
Paste the generated JSON or upload the file.

## 4) GitHub-safe checklist

- Commit `config/license_public.pem`
- DO NOT commit `.env`
- DO NOT commit `tools/SELLER_PRIVATE_KEY_DO_NOT_COMMIT.pem`
- DO NOT commit customer license files
- DO NOT commit live uploads or session files

## 5) Important limitation

Because this is a PHP web application distributed with source code, no protection is absolute.
This mechanism prevents easy unauthorized deployment, but a determined developer could still modify the source.
For stronger protection, combine this with ionCube/SourceGuardian or a hosted licensing server.
