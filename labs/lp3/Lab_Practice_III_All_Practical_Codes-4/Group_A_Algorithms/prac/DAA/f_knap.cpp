#include <iostream>
#include <algorithm>
#include <vector>
#include <iomanip>
using namespace std;

struct Item {//b1
    double ratio;  // 8 bytes
    int value;     // 4 bytes
    int weight;    // 4 bytes
}; //b1            // Total: 16 bytes


int main(){//b2

    int capacity;
    int len;

    cout << "Enter no.of items - ";
    cin >> len;
    
    cout << "Enter Capacity - ";
    cin >> capacity;

    vector<Item> vec(len);
    int i = 1 , wght = 0 , val = 0;

    for(auto& ele : vec){//b3
            cout << "Enter value & weight of item no." << i++ << " - ";
            cin >> val >> wght;

            if(wght <= 0){//b4
                cout << "Weight can't be non-positive";
                break;
            }//b4

            ele.value = val; 
            ele.weight = wght;
            ele.ratio = val / wght;
    }//b3
    
    sort(vec.begin() , vec.end() , [](const Item& x , const Item& y){ 
                                                return x.ratio > y.ratio; 
                                                } 
             );

    int take = 0;
    double total = 0;
    for(auto& ele : vec){//b5
            if(!capacity) break;
            take = min(capacity , ele.weight);
            total += take * ele.ratio;
            capacity -= take;
            cout << "Weight taken = " << take << " , value taken = " << take * ele.ratio << endl;
    }//b5

    cout << "Total value = " << total << endl;

    for(auto& ele : vec){//b3
            //cout << ele.value << " " << ele.weight << " ";
    }//b3

    return 0;
}//b2

