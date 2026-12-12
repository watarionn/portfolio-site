# Portfolio Site

Public source repository for the portfolio website, selected browser-side tools, applications, and reviewed public service code.

## Production authority

For code and assets that are safe to publish, this repository is the canonical source of truth for the production website.

GitHub Actions does not publish this site. Merging to `main` updates the canonical source. Production requires a separately authorized release from a local operator, verified FTPS, and independent HTTPS readback. Only reviewed public assets belong here. Credentials, server settings, private assets and runtime data stay outside this repository.

## 画面文言の制作規則

サイト内で新しい画面を作る場合、または画面文言を修正する場合は [日本語表記・文章規則](docs/WEB_JAPANESE_COPY_RULES.md) を参照する。日本語で表せるUIラベルは日本語とし、国語として不要な読点や宣伝的なキャッチコピーを使わない。既存の作品固有名、内部ID、URL、機能説明と世界観の本文は誤って改変しない。

## Publication boundary

Only material explicitly approved for public release may be committed here. `tools/validate_public_repo.py` enforces the reviewed public/private boundary, while `tools/build_deployment.py` creates the production artifact from `config/deployment-map.json`.

The public repository validator continues to lock separately reviewed source slices such as HoloScope, SHISHA, and SECRET where exact source identity is part of their publication contract.

## Deployment prerequisites

The CloudFree operator reads credentials from Windows Credential Manager. Ordinary releases upload approved changed files only. Deletion, server configuration and database changes require separate authorization. See [publication policy](PUBLICATION_POLICY.md).

## License

No open-source license has been selected yet. Unless a license is added later, all rights are reserved.
