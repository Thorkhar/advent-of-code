#!/bin/bash
cd "$(dirname "$0")"
g++ ./day-four/main.cpp ./day-four/class/Barcode.cpp -o dayfour && ./dayfour && rm ./dayfour
