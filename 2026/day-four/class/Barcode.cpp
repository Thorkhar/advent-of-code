#include "./Barcode.h"
#include <string>

Barcode::Barcode(std::string barcode) {
    m_barcode=barcode;
}

std::string Barcode::barcode() {
    return m_barcode;
}
