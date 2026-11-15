#include <iostream>
#include <vector>
#include <algorithm>
using namespace std;

int soln_rec(int i , int w , vector<int> wt , vector<int> val){//b1
                                                               //
    if(i <= 0 || w <= 0) return 0;

    int res = soln_rec(i - 1 , w , wt , val);

    if(wt[i - 1] <= w)
            res = max(res , val[i - 1] + soln_rec(i - 1, w - wt[i - 1] , wt , val));

    return res;
}//b1




int main() {
    int n, W;
    cout << "Number of items: ";
    cin >> n;
    cout << "Capacity: ";
    cin >> W;

    vector<int> wt(n), val(n);
    for (int i = 0; i < n; i++) {
        cout << "Value and weight of item " << i + 1 << ": ";
        cin >> val[i] >> wt[i];
    }

    cout << "Maximum value = " << soln_rec(n, W, wt, val) << '\n';
}
