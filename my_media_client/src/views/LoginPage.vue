<template>
    <div class="d-flex justify-content-center py-3">
        <p class="btn btn-danger text-white btn-sm mr-4" @click="home()" v-if="!tokenStatus">Home</p>
        <p class="btn bg-dark text-white btn-sm" @click="login()">Login</p>
    </div>

    <div class="container col-5 shadow-sm my-5 p-5">
        <div class="alert alert-danger" role="alert" v-if="userStatus">
            The Credentials Do Not Match!
        </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                    placeholder="Enter email" v-model="UserData.email">
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" v-model="UserData.password">
            </div>
            <button type="button" class="btn btn-primary" @click="accountLogin()">Login</button>
            <!-- <button @click="check()">Check Token Button</button> -->

    </div>
</template>

<script src="../js/login.js"></script>
