#include <iostream>
#include <vector>
#include <algorithm>

using namespace std;

int main() {
    int n, W;
    cout << "Number of items: ";
    cin >> n;
    cout << "Capacity: ";
    cin >> W;

    vector<int> wt(n), val(n);
    for (int i = 0; i < n; i++) {
        cout << "Weight and value of item " << i + 1 << ": ";
        cin >> wt[i] >> val[i];
    }

    vector<int> dp(W + 1, 0);

    for (int i = 1; i <= n; i++) {
        for (int w = W; w >= wt[i - 1]; w--) {
            dp[w] = max(dp[w], val[i - 1] + dp[w - wt[i - 1]]);
        }
    }

    cout << "Maximum value = " << dp[W] << '\n';
}

