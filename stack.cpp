#include <iostream>
#include <stack>
#include <queue>
#include <list>
using namespace std;
int main() {
// Stack
stack<int> s;
s.push(10);
s.push(20);
s.push(30);
cout << "Stack top: " << s.top() << endl;
s.pop();
cout << "Stack top after pop: " << s.top() << endl;
// Queue
queue<int> q;
q.push(1);
q.push(2);
q.push(3);
cout << "Queue front: " << q.front() << endl;
q.pop();
cout << "Queue front after pop: " << q.front() << endl;
// Linked List
list<int> l;
l.push_back(100);
l.push_back(200);
l.push_front(50);
cout << "Linked list elements: ";
for (int x : l) {
cout << x << " ";
}
cout << endl;
l.remove(100);
cout << "Linked list after removal: ";
for (int x : l) {
cout << x << " ";
}
cout << endl;
return 0;
}