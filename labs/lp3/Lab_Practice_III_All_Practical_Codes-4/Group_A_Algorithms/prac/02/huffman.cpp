#include <iostream>
#include <vector>
#include <unordered_map>
#include <queue>

using namespace std;

struct Node{
    char c;
    int f;
    Node *l , *r;

    Node(char ch , int freq) : c(ch) , f(freq) , l(nullptr) , r(nullptr) {}
};

struct Compare{
    bool operator()(Node* a , Node* b){
        return a->f > b->f;
    }
};

void makecodes(Node *root , string code , unordered_map<char , string>& codes){
    if(!root) return;

    if(!root->l && !root->r)
        codes[root->c] = code.empty() ? "0" : code;
    
    makecodes(root->l , code + "0" , codes);
    makecodes(root->r , code + "1" , codes);
}

void free_tree(Node *n){
    if(n){
        free_tree(n->l);
        free_tree(n->r);
        delete n;
    }
}

int main(){
    string str;
    cout << "Enter text - ";
    getline(cin , str);

    unordered_map<char , int> freq;
    for(char c : str) 
        freq[c]++;

    priority_queue<Node* , vector<Node*> , Compare> pq;

    for(auto [c,f] : freq)
        pq.push(new Node(c,f));

    while(pq.size() > 1){
        Node *a = pq.top();
        pq.pop();
        Node *b = pq.top();
        pq.pop();

        Node *p = new Node('\0' , a->f + b->f);
        p->l = a;
        p->r = b;
        pq.push(p);
    }

    Node *root = pq.top();
    unordered_map<char , string> codes;
    makecodes(root , "" , codes);
    
    cout << "Huffman codes:\n";
    for (auto [c, code] : codes) {
        cout << c << " : " << code << '\n';
    }

    cout << "Encoded text: ";
    for (char c : str) {
        cout << codes[c];
    }
    cout << '\n';

    free_tree(root);
    return 0;
}
