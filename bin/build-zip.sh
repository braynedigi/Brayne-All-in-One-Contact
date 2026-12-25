#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BUILD_DIR="${ROOT_DIR}/build"
STAGE_DIR="${BUILD_DIR}/baio-contact"
ZIP_PATH="${ROOT_DIR}/baio-contact.zip"

rm -rf "${BUILD_DIR}" "${ZIP_PATH}"
mkdir -p "${STAGE_DIR}"

# Copy plugin files into a single top-level baio-contact folder.
# Exclude VCS, GitHub metadata, docs meant for the repository, and local build output.
tar -C "${ROOT_DIR}" \
  --exclude='./.git' \
  --exclude='./.github' \
  --exclude='./.gitignore' \
  --exclude='./README.md' \
  --exclude='./build' \
  --exclude='./dist' \
  --exclude='./bin' \
  --exclude='./baio-contact.zip' \
  --exclude='./.DS_Store' \
  -cf - . | tar -C "${STAGE_DIR}" -xf -

(
  cd "${BUILD_DIR}"
  zip -r "${ZIP_PATH}" baio-contact >/dev/null
)

echo "Created ${ZIP_PATH}"
