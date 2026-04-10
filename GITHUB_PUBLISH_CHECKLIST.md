# GitHub Publish Checklist

- [ ] Run `php tools/generate_license_keys.php`
- [ ] Confirm `config/license_public.pem` is updated
- [ ] Confirm `tools/SELLER_PRIVATE_KEY_DO_NOT_COMMIT.pem` is NOT committed
- [ ] Confirm `.env` is NOT committed
- [ ] Confirm `storage/license/license.json` is NOT committed
- [ ] Confirm no customer DB dump or real production data is committed
- [ ] Confirm demo credentials are intentional
- [ ] Confirm LICENSE.md is present
- [ ] Confirm README_LICENSE_PROTECTION.md is present
