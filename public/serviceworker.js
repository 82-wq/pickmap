self.addEventListener('push',function (e){
    let data = e.data.json()
    const options = {
        body : data.body,
        icon : 'https://visapickmap.com/op.jpg',
        data : {url : data.url}
    }
    console.log('listener :::')
    console.log(data)
    e.waitUntil(self.registration.showNotification(data.title,options))
})

self.addEventListener('notificationclick',function (e){
    e.waitUntil(clients.openWindow(e.notification.data.url))
})
