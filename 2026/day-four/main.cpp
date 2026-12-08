#include <fstream>
#include <iostream>
#include <string>
#include <vector>
#include "class/Barcode.h"
using namespace std;

vector<Barcode> read_barcodes(string filename) {
  vector<Barcode> barcodes;
  ifstream barcode_file(filename);
  if (!barcode_file.is_open()) {
    cout << "Unable to open barcode file" << endl;
  }

  string line;
  while (getline(barcode_file, line)) {
    barcodes.push_back(Barcode(line));
  }

  barcode_file.close();
  return barcodes;
}

int main() {
  vector<Barcode> barcodes = read_barcodes("day-four/input.txt");

  for (Barcode barcode : barcodes) {
    cout << barcode.barcode() << endl;
  }
  return 0;
}
