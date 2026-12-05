from pathlib import Path
import re

s = Path(r"d:\OSPanel\home\67transfer.local\main\public\jesko-port-5\js\slater-45776.js").read_text(
    encoding="utf-8"
)
for name in [
    "initPreloaderWindow",
    "initPreloaderAnimation",
    "preloader-window",
    "preloader-knob",
    "shade",
    "window",
]:
    print(name, s.count(name), "at", s.find(name))

a = s.find("function initPreloaderWindow")
b = s.find("function initPreloaderHide")
print("==== initPreloaderWindow ====")
print(s[a:b])
print("==== initPreloaderAnimation ====")
a = s.find("function initPreloaderAnimation")
b = s.find("function initPreloaderWindow")
print(s[a:b])
