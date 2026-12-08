#!/bin/bash
cd "$(dirname "$0")"
g++ ./day-four/main.cpp -o dayfour && ./dayfour && rm ./dayfour
