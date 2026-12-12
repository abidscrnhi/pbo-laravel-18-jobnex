import sys
from pathlib import Path
from rembg import remove

source, target = map(Path, sys.argv[1:3])
target.parent.mkdir(parents=True, exist_ok=True)
target.write_bytes(remove(source.read_bytes()))
