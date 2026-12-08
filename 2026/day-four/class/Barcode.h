#ifndef ADVENT_OF_CODE_BARCODE_H
#define ADVENT_OF_CODE_BARCODE_H
#include <string>

class Barcode {
    std::string m_barcode;

    public:
        Barcode(std::string barcode);

        std::string barcode();
};


#endif //ADVENT_OF_CODE_BARCODE_H
