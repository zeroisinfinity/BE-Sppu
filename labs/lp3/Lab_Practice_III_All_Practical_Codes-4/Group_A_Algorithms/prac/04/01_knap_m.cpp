#include <iostream>
#include <vector>
#include <algorithm>
using namespace std;


int soln_mem(int i , int w , vector<int>& wt , vector<int>& val , vector<vector<int>>& mem){//b1
                                                               
    if(i <= 0 || w <= 0) return 0;

    if(mem[i][w] != -1) return mem[i][w];

    int res = soln_mem(i-1,w,wt,val,mem);

    if(wt[i - 1] <= w)
            res = max(res , val[i - 1] + soln_mem(i - 1, w - wt[i - 1] , wt , val , mem));

    return mem[i][w] = res;
}//b1




int main() {
    int n, W;
    cout << "Number of items: ";
    cin >> n;
    cout << "Capacity: ";
    cin >> W;
    vector<vector<int>> mem(n+1,vector<int>(W+1,-1));
    vector<int> wt(n), val(n);
    for (int i = 0; i < n; i++) {
        cout << "Value and weight of item " << i + 1 << ": ";
        cin >> val[i] >> wt[i];
    }

    cout << "Maximum value = " << soln_mem(n, W, wt, val,  mem) << '\n';
}

