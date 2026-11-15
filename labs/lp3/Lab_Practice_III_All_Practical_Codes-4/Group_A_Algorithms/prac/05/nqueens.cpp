#include <iostream>
#include <vector>

using namespace std;

int n , soln = 0;

bool safe(vector<int>& q , int row , int col){
    for(int r = 0 ; r < row ; ++r){
        if(abs(q[r] - col) == abs(r - row) || q[r] == col) return false;
    }
    return true;
}

void place(vector<int>& q , int row){//b2
        if(row == n){
            soln++;
            cout << "Solution " << soln << ":\n";
            for (int r = 0; r < n; r++) {
                for (int c = 0; c < n; c++) {
                    cout << (q[r] == c ? "Q " : ". ");
                }
                cout << '\n';
            }
            cout << '\n';
            return;
        }

        for(int c = 0 ; c < n ; ++c){//b3
                if(safe(q,row,c)){
                        q[row] = c;
                        place(q,row+1);
                }
        }//b3
}//b2



int main(){//b1

        cout << "Enter N (1 to 15): ";
        cin >> n;

        if (n < 1 || n > 15) {
            cout << "Invalid N.\n";
            return 1;
        }
        
        vector<int> q(n,-1);
        place(q,0);

        return 0;
}//b1
