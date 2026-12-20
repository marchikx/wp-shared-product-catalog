#!/usr/bin/env bash
# Local helper (WSL): copy the working tree to ~/wpcat so the stand runs on the Linux filesystem.
rsync -a --delete --exclude .git --exclude node_modules --exclude .stand --exclude vendor --exclude results --exclude screenshots \
  /mnt/c/Users/march/Documents/wp-shared-product-catalog/ "$HOME/wpcat/"
