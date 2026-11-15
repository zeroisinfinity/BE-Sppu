#include <iostream>
#include <vector>
#include <algorithm>
using namespace std;

struct Item{//b1
    double ratio;
    int weight;
    int value;
    int id;
};//b1

int bestval = 0;
vector<int> bestset;

void solve(vector<Item>& a , int i , int w , int val , int cap , vector<int>& chosen){//b2
            if(w > cap) return;

            if(i == a.size()){//b3
                    if(val > bestval){//b4
                         bestval = val;
                         bestset = chosen;
                    }//b4
                    return;
            }//b3

            int bound = val , rem = cap - w;
            for(int j = i ; j < a.size() && rem > 0 ; ++j){//b5
                    double take = min(rem , a[j].weight);
                    bound += take * a[j].ratio;
                    rem -= take;
            }//b5

            if(bound <= bestval) return;

            chosen.push_back(a[i].id);
            solve(a , i + 1 , w + a[i].weight , val + a[i].value , cap , chosen);
            chosen.pop_back();
            solve(a , i + 1 , w , val , cap , chosen);

}

int main() {
    int n;
    double cap;
    cout << "Number of items: ";
    cin >> n;
    cout << "Capacity: ";
    cin >> cap;

    vector<Item> a(n);
    for (int i = 0; i < n; i++) {
        cout << "Value and weight: ";
        cin >> a[i].value >> a[i].weight;

        if (a[i].weight <= 0) {
            cout << "Weight must be positive.\n";
            return 1;
        }

        a[i].ratio = a[i].value / a[i].weight;
        a[i].id = i + 1;
    }

    sort(a.begin(), a.end(), [](auto& x, auto& y) {
        return x.ratio > y.ratio;
    });

    vector<int> chosen;
    solve(a, 0, 0, 0, cap, chosen);

    cout << "Maximum value = " << bestval << "\nSelected item numbers: ";
    for (int x : bestset) {
        cout << x << " ";
    }
    cout << '\n';
}

